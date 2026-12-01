<?php

// ============================================
// 🎓 MAHASISWA CONTROLLER (Tanpa Login)
// ============================================

// app/Http/Controllers/Public/StudentController.php
namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Score;
use App\Models\Complaint;
use App\Models\CertificateSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class StudentController extends Controller
{
    
    // Halaman utama cek nilai
    public function index()
    {
        return view('public.index');
    }

    // Cek nilai mahasiswa
public function checkScore(Request $request)
{
    $request->validate([
        'npm' => 'required|string',
    ]);

    $student = Student::with(['faculty', 'score'])
        ->where('npm', $request->npm)
        ->first();

    // ❌ Tidak terdaftar
    if (!$student) {
        return redirect()->route('home')->with('status', 'tidak_terdaftar');
    }

    // ❌ Belum menyelesaikan (SALAH SATU belum)
    if (!$student->absensi || !$student->acc) {
        return redirect()->route('home')->with('status', 'belum_selesai');
    }

    // ❌ Belum ada score
    if (!$student->score) {
        return redirect()->route('home')->with('status', 'belum_selesai');
    }

    // ❌ Tidak lulus
    if ($student->score->status === 'tidak_lulus') {
        return redirect()->route('home')->with('status', 'tidak_lulus');
    }

    // ✅ LULUS
    return redirect()->route('student.preview', $student->npm);
}
    // Preview sertifikat
    public function previewCertificate($npm)
{
    $student = Student::with(['faculty', 'score'])
        ->where('npm', $npm)
        ->firstOrFail();

    if (!$student->score || $student->score->status !== 'lulus') {
        return redirect()->route('home')
            ->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }

    // 🔥 TAMBAHKAN INI
    $expiredAt = Carbon::parse($student->score->created_at)
        ->addDays(30);

    return view('public.preview', compact('student', 'expiredAt'));
}

    // Download sertifikat PDF
public function downloadCertificate($npm)
{
    $student = Student::with('faculty')
        ->where('npm', $npm)
        ->firstOrFail();

    $setting = CertificateSetting::first();

    $score = DB::transaction(function () use ($student, $setting) {

        $score = Score::where('student_id', $student->id)
            ->lockForUpdate()
            ->first();

        if (!$score) {
            $score = Score::create([
                'student_id' => $student->id,
                'npm' => $student->npm,
                'status' => 'lulus',
                'certificate_number' => null,
                'is_downloaded' => 0,
                'download_count' => 0,
                'downloaded_at' => null,
            ]);
        }

        if (!$score->certificate_number) {
            $score->certificate_number = $this->generateCertificateNumber($setting);
        }

        $score->is_downloaded = 1;
        $score->downloaded_at = $score->downloaded_at ?? now();
        $score->download_count = ($score->download_count ?? 0) + 1;
        $score->save();

        return $score;
    });

    $pdf = Pdf::loadView('pdf.certificate', [
        'student' => $student,
        'score' => $score,
        'setting' => $setting,
        'certificate_number' => $score->certificate_number,
    ]);

    return $pdf->download('sertifikat-' . $student->npm . '.pdf');
}

private function generateCertificateNumber($setting)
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

    // Submit aduan
public function submitComplaint(Request $request)
{
    $request->validate([
        'npm' => 'required|exists:students,npm',
        'message' => 'required|string|min:10',
    ]);

    $student = Student::where('npm', $request->npm)->first();

    if (!$student) {
        return back()
            ->withInput()
            ->with('error', 'Data mahasiswa tidak ditemukan.');
    }

    DB::table('complaints')->insert([
        'student_id' => $student->id,
        'faculty_id' => $student->faculty_id,
        'message' => $request->message,
        'status' => 'pending',
        'admin_notes' => null,
        'resolved_at' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Aduan berhasil dikirim. Mohon menunggu konfirmasi admin.');

    
}
}