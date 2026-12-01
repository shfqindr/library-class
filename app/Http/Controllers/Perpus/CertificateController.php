<?php

namespace App\Http\Controllers\Perpus;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Score;
use App\Models\CertificateSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function index(Request $request)
{
    $query = Student::with(['faculty', 'score']);

    if ($request->filled('keyword')) {
        $keyword = $request->keyword;

        $query->where(function ($q) use ($keyword) {
            $q->where('name', 'like', "%{$keyword}%")
              ->orWhere('npm', 'like', "%{$keyword}%");
        });
    }

    $students = $query
        ->latest()
        ->paginate(10)
        ->appends($request->query());

    $setting = CertificateSetting::first();

    $templates = Storage::disk('public')->files('certificates');

    return view(
        'perpus.certificates.index',
        compact('students', 'setting', 'templates')
    );
}

public function updateSettings(Request $request)
{
    $request->validate([
        'certificate_code' => 'required|string|max:100',
        'download_deadline' => 'nullable|date',
        'template' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        'unlimited_download' => 'nullable',

        // Nomor sertifikat
        'number_top' => 'required|numeric',
        'number_right' => 'required|numeric',
        'number_font_size' => 'required|integer|min:8|max:72',

        // Nama mahasiswa
        'name_top' => 'required|numeric',
        'name_left' => 'required|numeric',
        'name_font_size' => 'required|integer|min:8|max:72',

        // Deskripsi
        'description_top' => 'required|numeric',
        'description_left' => 'required|numeric',
        'description_width' => 'required|numeric|min:10|max:100',
        'description_font_size' => 'required|integer|min:8|max:72',
    ]);

    $setting = CertificateSetting::first();

    if (!$setting) {
        $setting = new CertificateSetting();
        $setting->is_active = 1;
    }

    // Pengaturan umum
    $setting->certificate_code = $request->certificate_code;
    $setting->download_deadline = $request->download_deadline;
    $setting->unlimited_download = $request->has('unlimited_download');

    // Layout nomor sertifikat
    $setting->number_top = $request->number_top;
    $setting->number_right = $request->number_right;
    $setting->number_font_size = $request->number_font_size;

    // Layout nama mahasiswa
    $setting->name_top = $request->name_top;
    $setting->name_left = $request->name_left;
    $setting->name_font_size = $request->name_font_size;

    // Layout deskripsi
    $setting->description_top = $request->description_top;
    $setting->description_left = $request->description_left;
    $setting->description_width = $request->description_width;
    $setting->description_font_size = $request->description_font_size;

    // Upload template (opsional)
    if ($request->hasFile('template')) {

        // Hapus template lama jika ada
        if ($setting->template_path &&
            Storage::disk('public')->exists($setting->template_path)) {

            Storage::disk('public')->delete($setting->template_path);
        }

        $setting->template_path = $request->file('template')
            ->store('certificates', 'public');
    }

    $setting->save();

    return redirect()
        ->route('perpus.certificates.index')
        ->with('success', 'Pengaturan sertifikat berhasil diperbarui.');
}

public function uploadTemplate(Request $request)
{
    $templates = Storage::disk('public')->files('certificates');

    if (count($templates) >= 5) {
        return redirect()
            ->route('perpus.certificates.index')
            ->with('error', 'Template sertifikat maksimal 5 file. Hapus salah satu template sebelum menambah baru.');
    }

    $request->validate([
        'template' => 'required|image|mimes:jpg,jpeg,png|max:4096',
    ]);

    $request->file('template')->store('certificates', 'public');

    return redirect()
        ->route('perpus.certificates.index')
        ->with('success', 'Template sertifikat berhasil ditambahkan.');
}

public function useTemplate(Request $request)
{
    $request->validate([
        'template_path' => 'required|string',
    ]);

    if (!Storage::disk('public')->exists($request->template_path)) {
        return back()->with('error', 'Template tidak ditemukan.');
    }

    $setting = CertificateSetting::first();

    if (!$setting) {
        $setting = new CertificateSetting();
        $setting->is_active = 1;
    }

    $setting->template_path = $request->template_path;
    $setting->save();

    return back()->with('success', 'Template berhasil dijadikan template aktif.');
}

public function deleteTemplate(Request $request)
{
    $request->validate([
        'template_path' => 'required|string',
    ]);

    $setting = CertificateSetting::first();

    if ($setting && $setting->template_path === $request->template_path) {
        return back()->with('error', 'Template yang sedang digunakan tidak bisa dihapus.');
    }

    if (Storage::disk('public')->exists($request->template_path)) {
        Storage::disk('public')->delete($request->template_path);
    }

    return redirect()
        ->route('perpus.certificates.index')
        ->with('success', 'Template sertifikat berhasil dihapus.');
}

public function download($npm)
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
            $score->is_downloaded = 1;
            $score->downloaded_at = now();
        }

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

public function templatePreview(Request $request)
{
    $path = $request->query('path');

    abort_unless(
        $path && Storage::disk('public')->exists($path),
        404
    );

    return response()->file(
        Storage::disk('public')->path($path)
    );
}

public function resetCertificateNumbers()
{
    Score::query()->update([
        'certificate_number' => null,
        'is_downloaded' => 0,
        'downloaded_at' => null,
        'download_count' => 0,
        'certificate_setting_id' => null,
    ]);

    return redirect()
        ->route('perpus.certificates.index')
        ->with('success', 'Semua nomor sertifikat berhasil direset.');
}

}