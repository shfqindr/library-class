<?php

namespace App\Http\Controllers\Perpus;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Score;
use App\Models\ClassEvent;
use App\Models\ClassSession;
use App\Models\Submission;
use App\Models\Complaint;
use App\Models\Report;
use App\Models\Faculty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;
use Illuminate\Support\Str;
use App\Imports\ScoresImport;
use App\Exports\ArrayExport;
use App\Exports\ReportsExports;
use App\Mail\SubmissionResponded;
use Barryvdh\DomPDF\Facade\Pdf;

class PerpusController extends Controller
{
    public function dashboard()
    {
        $facultiesData = Faculty::withCount('students')->get();
        
        $stats = [
            'total_students' => Student::count(),
            'total_passed' => Score::where('status', 'lulus')->count(),
            'total_failed' => Score::where('status', 'tidak_lulus')->count(),
            'total_downloaded' => Score::where('is_downloaded', true)->count(),
            'pending_submissions' => Submission::where('status', 'pending')->count(),
            'pending_complaints' => Complaint::where('status', 'pending')->count(),
            'pending_validation' => Student::where('is_submitted', false)->count(),
        ];

        return view('perpus.dashboard', compact('stats', 'facultiesData'));
    }

    // Upload Pendaftar
   public function importStudentsForm()
{
    $classSessions = ClassSession::where('is_active', 1)->get();
    $faculties = Faculty::all();

    return view('perpus.students.import', compact(
        'classSessions',
        'faculties'
    ));
}

public function importStudents(Request $request)
{
    $request->validate([
        'class_session_id' => 'required|exists:class_sessions,sesi',
        'class_date'       => 'required|date',
        'sesi'             => 'required|integer|min:1|max:3',
        'faculty_id'       => 'required',
        'file'             => 'required|mimes:xlsx,xls,csv',
    ]);

    DB::beginTransaction();

    try {

        // 🔎 Cari atau buat event
        $event = ClassEvent::firstOrCreate([
            'class_session_id' => $request->class_session_id,
            'class_date'       => $request->class_date,
            'sesi'             => $request->sesi,
        ]);

        $rows = Excel::toArray([], $request->file)[0];

        unset($rows[0]); // hapus header

        foreach ($rows as $row) {

            $name      = trim($row[0] ?? '');
            $npm       = trim($row[1] ?? '');
            $fileTugas = trim($row[2] ?? '');
            $linkJurnal= trim($row[3] ?? '');

            if (!$name || !$npm) {
                continue;
            }

            // 🔎 Tentukan fakultas
            if ($request->faculty_id === 'gabungan') {

                // ambil digit ke-4 NPM
                $digit = substr($npm, 3, 1);

                $facultyMap = [
                    '1' => 'feb',
                    '2' => 'fp',
                    '3' => 'ft',
                    '4' => 'fisip',
                    '5' => 'fad',
                    '7' => 'fh',
                    '8' => 'fik',
                    '9' => 'fk'
                ];

                if (!isset($facultyMap[$digit])) {
                    continue;
                }

                $faculty = Faculty::where('slug', $facultyMap[$digit])->first();

            } else {

                $faculty = Faculty::find($request->faculty_id);

            }

            if (!$faculty) {
                continue;
            }

            // 🔎 Cek apakah mahasiswa sudah ada di event ini
            $exists = Student::where('class_event_id', $event->id)
                        ->where('npm', $npm)
                        ->exists();

            if ($exists) {
                continue;
            }

            // 🔎 Simpan mahasiswa
            Student::create([
                'class_event_id'   => $event->id,
                'npm'              => $npm,
                'name'             => $name,
                'faculty_id'       => $faculty->id,
                'registration_date'=> $request->class_date,
                'file_tugas_url'   => $fileTugas,
                'link_jurnal'      => $linkJurnal,
                'absensi'          => 0,
                'acc'              => 0,
                'needs_revision'   => 0,
                'is_submitted'     => 0,
            ]);
        }

        DB::commit();

        return back()->with('success', 'Upload berhasil. Mahasiswa baru ditambahkan.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}

public function updateValidationBulk(Request $request)
{
    $studentsData = $request->input('students', []);

    if (empty($studentsData)) {
        return back()->with('error', 'Tidak ada data yang dikirim.');
    }

    foreach ($studentsData as $studentId => $data) {
        $student = Student::find($studentId);
        if (!$student) {
            continue;
        }

        // Update absensi, acc, keterangan
        $student->update([
            'absensi'   => isset($data['absensi']),
            'acc'       => isset($data['acc']),
            'keterangan'=> $data['keterangan'] ?? null,
        ]);

        // ⬇️ LOGIKA KELULUSAN OTOMATIS
        if ($student->absensi && $student->acc && !$student->score) {
            Score::create([
                'student_id' => $student->id,
                'npm'        => $student->npm,
                'status'     => 'lulus',
                'notes'      => 'Validasi admin perpustakaan',
            ]);
        }
    }

    return back()->with('success', 'Data mahasiswa berhasil divalidasi.');
}


    // Validasi Mahasiswa
    public function studentsValidation(Request $request)
    {
        $query = Student::with(['faculty'])
            ->where('is_submitted', false);

        if ($request->faculty_id) {
            $query->where('faculty_id', $request->faculty_id);
        }

        if ($request->status === 'validated') {
            $query->where('absensi', true)->where('acc', true);
        } elseif ($request->status === 'pending') {
            $query->where(function($q) {
                $q->where('absensi', false)->orWhere('acc', false);
            });
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(20);
        $faculties = Faculty::all();

        return view('perpus.students.validation', compact('students', 'faculties'));
    }

public function saveValidation(Request $request)
{
    foreach ($request->students as $id => $data) {

        $student = Student::find($id);
        if (!$student) continue;

        $student->update([
            'absensi' => isset($data['absensi']) ? 1 : 0,
            'acc' => isset($data['acc']) ? 1 : 0,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

    
        if ($student->absensi && $student->acc) {

            Score::updateOrCreate(
                ['student_id' => $student->id],
                [
                    'npm' => $student->npm,
                    'status' => 'lulus',
                    'notes' => $student->keterangan ?? 'Validasi admin',
                ]
            );

            $student->update([
                'is_submitted' => true
            ]);
        }
    }

    return back()->with('success', 'Data berhasil disimpan.');
}
public function saveAndProcess(Request $request)
{
    foreach ($request->students ?? [] as $id => $data) {

        $absensi = isset($data['absensi']);
        $acc = isset($data['acc']);

        $student = Student::find($id);
        if (!$student) continue;

        // 1️⃣ Simpan validasi
        $student->update([
            'absensi' => $absensi,
            'acc' => $acc,
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        // 2️⃣ Jika layak & belum disubmit → masukkan ke scores
        if ($absensi && $acc && !$student->is_submitted) {

            Score::create([
                'student_id' => $student->id,
                'npm' => $student->npm,
                'status' => 'lulus',
                'notes' => 'Validasi admin perpustakaan',
            ]);

            $student->update(['is_submitted' => true]);
        }
    }

    return back()->with('success', 'Data berhasil disimpan dan diproses.');
}


  public function updateStudentValidation(Request $request, $id)
{
    $student = Student::findOrFail($id);

    // ambil data sesuai struktur form
    $data = $request->input("students.$id");

    $student->update([
        'absensi' => isset($data['absensi']) ? 1 : 0,
        'acc' => isset($data['acc']) ? 1 : 0,
        'keterangan' => $data['keterangan'] ?? null,
    ]);

    // 🔥 AUTO INSERT KE SCORES
    if ($student->absensi && $student->acc) {

        Score::updateOrCreate(
            ['student_id' => $student->id],
            [
                'npm' => $student->npm,
                'status' => 'lulus',
                'notes' => $student->keterangan ?? 'Validasi admin perpustakaan',
            ]
        );

        $student->update([
            'is_submitted' => true
        ]);
    }

    return back()->with('success', 'Data mahasiswa berhasil diupdate.');
}

public function submitStudentToScores(Request $request)
{
    DB::beginTransaction();

    try {

        foreach ($request->students as $studentId => $data) {

            if (!isset($data['selected'])) {
                continue;
            }

            $student = Student::find($studentId);

            if (!$student) continue;

            // wajib lulus dulu
            if (!$student->absensi || !$student->acc) continue;

            // cegah double submit
            if ($student->is_submitted) continue;

            // 🚀 INSERT / UPDATE SCORE
            Score::updateOrCreate(
                ['student_id' => $student->id], // UNIQUE KEY
                [
                    'npm' => $student->npm,
                    'status' => 'lulus',
                    'notes' => $data['keterangan'] ?? 'Validasi admin perpustakaan',
                ]
            );

            // update student
            $student->update([
                'is_submitted' => true
            ]);
        }

        DB::commit();

        return back()->with('success', 'Data mahasiswa berhasil diproses.');

    } catch (\Throwable $e) {

        DB::rollBack();

        return back()->with('error', 'Terjadi kesalahan.');
    }
}
public function studentsList(Request $request)
{
    // Untuk dropdown filter kelas lama
    $classSessions = ClassSession::orderBy('name', 'asc')->get();

    // Untuk tombol filter cepat di tengah
    $classEvents = ClassEvent::with('classSession')
        ->orderBy('class_date', 'desc')
        ->orderBy('sesi', 'asc')
        ->get();

    $students = null;

    $hasContextFilter =
        $request->filled('class_event_id') ||
        $request->filled('class_session_id') ||
        $request->filled('class_date') ||
        $request->filled('sesi');

    if ($hasContextFilter) {

        $studentQuery = Student::with(['faculty', 'event.classSession']);

        // Kalau klik tombol class_event langsung
        if ($request->filled('class_event_id')) {
            $studentQuery->where('class_event_id', $request->class_event_id);
        }

        // Kalau pakai filter manual kelas / tanggal / sesi
        else {
            $eventQuery = ClassEvent::query();

            if ($request->filled('class_session_id')) {
                $eventQuery->where('class_session_id', $request->class_session_id);
            }

            if ($request->filled('class_date')) {
                $eventQuery->whereDate('class_date', $request->class_date);
            }

            if ($request->filled('sesi')) {
                $eventQuery->where('sesi', $request->sesi);
            }

            $eventIds = $eventQuery->pluck('id');

            $studentQuery->whereIn('class_event_id', $eventIds);
        }

        // Search mahasiswa setelah konteks kelas/tanggal/sesi dipilih
        if ($request->filled('keyword')) {
            $filter = $request->get('filter', 'name');
            $keyword = $request->keyword;

            if ($filter === 'npm') {
                $studentQuery->where('npm', 'like', '%' . $keyword . '%');
            } else {
                $studentQuery->where('name', 'like', '%' . $keyword . '%');
            }
        }

        $students = $studentQuery
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
    }

    return view('perpus.students.index', compact(
        'students',
        'classSessions',
        'classEvents'
    ));
}

public function deleteClassStudents(Request $request)
{
    $eventIds = $this->getSpecificClassEventIds($request);

    if ($eventIds->isEmpty()) {
        return redirect()
            ->route('perpus.students.index')
            ->with('error', 'Pilih kelas, tanggal, dan sesi secara lengkap sebelum menghapus data mahasiswa.');
    }

    $deletedCount = Student::whereIn('class_event_id', $eventIds)->count();

    if ($deletedCount === 0) {
        return redirect()
            ->route('perpus.students.index')
            ->with('error', 'Tidak ada data mahasiswa pada kelas/event yang dipilih.');
    }

    Student::whereIn('class_event_id', $eventIds)->delete();

    return redirect()
        ->route('perpus.students.index')
        ->with('success', $deletedCount . ' data mahasiswa dari kelas terpilih berhasil dihapus.');
}

public function deleteClassEvent(Request $request)
{
    $eventIds = $this->getSpecificClassEventIds($request);

    if ($eventIds->isEmpty()) {
        return redirect()
            ->route('perpus.students.index')
            ->with('error', 'Pilih kelas, tanggal, dan sesi secara lengkap sebelum menghapus event kelas.');
    }

    $studentDeletedCount = Student::whereIn('class_event_id', $eventIds)->count();

    Student::whereIn('class_event_id', $eventIds)->delete();

    $eventDeletedCount = ClassEvent::whereIn('id', $eventIds)->count();

    ClassEvent::whereIn('id', $eventIds)->delete();

    return redirect()
        ->route('perpus.students.index')
        ->with(
            'success',
            $eventDeletedCount . ' event kelas dan ' . $studentDeletedCount . ' data mahasiswa berhasil dihapus.'
        );
}

private function getSpecificClassEventIds(Request $request)
{
    if ($request->filled('class_event_id')) {
        return collect([$request->class_event_id]);
    }

    if (
        !$request->filled('class_session_id') ||
        !$request->filled('class_date') ||
        !$request->filled('sesi')
    ) {
        return collect();
    }

    return ClassEvent::query()
        ->where('class_session_id', $request->class_session_id)
        ->whereDate('class_date', $request->class_date)
        ->where('sesi', $request->sesi)
        ->pluck('id');
}
    // Upload Nilai
    public function importScoresForm()
    {
        return view('perpus.scores.import');
    }
    public function storeClassSession(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255|unique:class_sessions,name',
        'description' => 'nullable|string|max:500',
    ]);

    $lastSesi = ClassSession::max('sesi') ?? 0;

    ClassSession::create([
        'sesi' => $lastSesi + 1,
        'name' => $data['name'],
        'slug' => Str::slug($data['name'], '_'),
        'description' => $data['description'] ?? null,
        'is_active' => true,
    ]);

    return redirect()
        ->route('perpus.students.import.form')
        ->with('success', 'Jenis kelas baru berhasil ditambahkan.');
}
    public function importScores(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new ScoresImport, $request->file('file'));
            
            return back()->with('success', 'Data nilai berhasil diimport!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    // Validasi Pengajuan
    public function submissions()
    {
        $submissions = Submission::with(['faculty', 'user'])
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('perpus.submissions.index', compact('submissions'));
    }
    
    public function showSubmission($id)
    {
        $submission = Submission::with(['faculty', 'user'])->findOrFail($id);
        return view('perpus.submissions.show', compact('submission'));
    }

    public function approveSubmission(Request $request, $id)
    {
        $request->validate([
            'admin_response' => 'required|string|min:10',
        ]);

        $submission = Submission::findOrFail($id);
        $submission->update([
            'status' => 'approved',
            'admin_response' => $request->admin_response,
            'responded_at' => now(),
        ]);

        Mail::to($submission->user->email)->send(new SubmissionResponded($submission));

        return back()->with('success', 'Pengajuan berhasil disetujui dan email notifikasi telah dikirim.');
    }

    public function rejectSubmission(Request $request, $id)
    {
        $request->validate([
            'admin_response' => 'required|string|min:10',
        ]);

        $submission = Submission::findOrFail($id);
        $submission->update([
            'status' => 'rejected',
            'admin_response' => $request->admin_response,
            'responded_at' => now(),
        ]);

        Mail::to($submission->user->email)->send(new SubmissionResponded($submission));

        return back()->with('success', 'Pengajuan berhasil ditolak dan email notifikasi telah dikirim.');
    }

    // Aduan
    public function complaints()
    {
        $complaints = Complaint::with(['student', 'faculty'])->latest()->paginate(10);
        return view('perpus.complaints.index', compact('complaints'));
    }
    public function editComplaint($id)
{
    $complaint = Complaint::findOrFail($id);

    $student = Student::where('npm', $complaint->npm)->first();

    return view('perpus.complaints.edit', compact('complaint', 'student'));
}

public function updateComplaint(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string',
    ]);

    $complaint = Complaint::findOrFail($id);

    // update nama mahasiswa
    Student::where('npm', $complaint->npm)
        ->update(['name' => $request->name]);

    // tandai aduan selesai
    $complaint->update([
        'status' => 'resolved',
    ]);

    return redirect()
        ->route('perpus.complaints.index')
        ->with('success', 'Nama mahasiswa berhasil diperbaiki.');
}

    public function resolveComplaint(Request $request, $id)
    {
        $complaint = Complaint::findOrFail($id);
        $complaint->markAsResolved($request->admin_notes);

        return back()->with('success', 'Aduan berhasil ditandai sebagai selesai.');
    }

    public function updateStudent(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string',
        'npm'  => 'required|string',
    ]);

    $student = Student::findOrFail($id);

    $student->update([
        'name' => $request->name,
        'npm'  => $request->npm,
    ]);

    return back()->with('success', 'Data mahasiswa berhasil diperbarui');
}
    // Laporan
  public function reports()
{
    $classSessions = ClassSession::where('is_active', 1)->get();
    $faculties = Faculty::all();

    return view('perpus.reports.index', compact(
        'classSessions',
        'faculties'
    ));
}
    public function generateReports(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
        ]);

        $faculties = Faculty::all();
        $generated = 0;

        foreach ($faculties as $faculty) {
            Report::generateForFaculty($faculty->id, $request->month, $request->year);
            $generated++;
        }

        return back()->with('success', "Berhasil generate {$generated} laporan bulanan.");
    }

   public function deleteClassSession($sesi)
{
    $classSession = ClassSession::where('sesi', $sesi)->firstOrFail();

    $hasEvent = ClassEvent::where('class_session_id', $sesi)->exists();

    if ($hasEvent) {
        return redirect()
            ->route('perpus.students.import.form')
            ->with('error', 'Kelas tidak bisa dihapus karena sudah memiliki event/jadwal kelas.');
    }

    $classSession->delete();

    return redirect()
        ->route('perpus.students.import.form')
        ->with('success', 'Jenis kelas berhasil dihapus.');
} 

public function exportReports(Request $request)
{
    $request->validate([
        'type' => 'required|in:faculty,class,date',
    ]);

    $query = Student::with(['classEvent.classSession','faculty']);

    // FILTER BY TYPE
    if ($request->type === 'faculty' && $request->faculty_id) {
        $query->where('faculty_id', $request->faculty_id);
    }

    if ($request->type === 'class' && $request->class_session_id) {
        $query->whereHas('classEvent', function($q) use ($request){
            $q->where('class_session_id', $request->class_session_id);
        });
    }

    if ($request->type === 'date' && $request->class_date) {
        $query->whereHas('classEvent', function($q) use ($request){
            $q->where('class_date', $request->class_date);
        });
    }

    $students = $query->get();

    $data = [];

    foreach($students as $student){

        $status = ($student->absensi == 1 && $student->acc == 1)
                    ? 'Lulus'
                    : 'Tidak Lulus';

        $data[] = [
            'Nama' => $student->name,
            'NPM' => $student->npm,
            'Fakultas' => $student->faculty->name ?? '-',
            'Kelas' => $student->classEvent->classSession->name ?? '-',
            'Tanggal' => $student->classEvent->class_date ?? '-',
            'Sesi' => $student->classEvent->sesi ?? '-',
            'Status' => $status,
        ];
    }

    // 🔥 AUTO FILE NAME
    $filename = 'Laporan_' . ucfirst($request->type) . '_' . now()->format('Ymd_His') . '.xlsx';

    return Excel::download(
    new ArrayExport($data),
    $filename
);
}

private function generateCertificateNumber($setting = null)
{
    $defaultNumber = 1;
    $defaultCode = 'UN63/LIBCLASS';

    if ($setting && $setting->certificate_code) {
        $parts = explode('/', $setting->certificate_code);

        $startNumber = isset($parts[0]) && is_numeric($parts[0])
            ? (int) $parts[0]
            : $defaultNumber;

        if (count($parts) >= 3 && is_numeric($parts[0])) {
            $code = strtoupper($parts[1] . '/' . $parts[2]);
        } else {
            $code = strtoupper($setting->certificate_code);
        }
    } else {
        $startNumber = $defaultNumber;
        $code = $defaultCode;
    }

    $lastNumber = Score::whereNotNull('certificate_number')
        ->lockForUpdate()
        ->get()
        ->map(function ($score) {
            return (int) explode('/', $score->certificate_number)[0];
        })
        ->filter(function ($number) {
            return $number > 0;
        })
        ->max();

    $nextNumber = $lastNumber
        ? max($lastNumber + 1, $startNumber)
        : $startNumber;

 $monthsRoman = [
    1 => 'I',
    2 => 'II',
    3 => 'III',
    4 => 'IV',
    5 => 'V',
    6 => 'VI',
    7 => 'VII',
    8 => 'VIII',
    9 => 'IX',
    10 => 'X',
    11 => 'XI',
    12 => 'XII',
];

$month = $monthsRoman[(int) now()->format('n')];
$year = now()->format('y');

return $nextNumber . '/' . $code . '/' . $month . '/' . $year;
}
public function sendRevision(Request $request, $npm)
{
    try {
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email',
            'message' => 'required|string',
            'attachment' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        Mail::send([], [], function ($mail) use ($request, $npm) {
            $mail->to($request->email)
                ->subject('Revisi Pengumpulan Library Class')
                ->html("
                    <p>Yth. Mahasiswa dengan NPM <strong>{$npm}</strong>,</p>
                    <p>{$request->message}</p>
                    <p>Silakan melakukan revisi sesuai arahan tersebut.</p>
                    <p>Terima kasih.</p>
                ");

            if ($request->hasFile('attachment')) {
                $mail->attach(
                    $request->file('attachment')->getRealPath(),
                    [
                        'as' => $request->file('attachment')->getClientOriginalName(),
                        'mime' => $request->file('attachment')->getMimeType(),
                    ]
                );
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Email revisi berhasil dikirim.',
        ]);

    } catch (\Throwable $e) {

        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}
}