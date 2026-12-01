<?php

namespace App\Http\Controllers\Fakultas;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\SubmissionCreated;
use Barryvdh\DomPDF\Facade\Pdf;

class FakultasController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $stats = [
            'pending' => Submission::where('faculty_id', $user->faculty_id)->where('status', 'pending')->count(),
            'approved' => Submission::where('faculty_id', $user->faculty_id)->where('status', 'approved')->count(),
            'rejected' => Submission::where('faculty_id', $user->faculty_id)->where('status', 'rejected')->count(),
        ];

        return view('fakultas.dashboard', compact('stats'));
    }

    public function submissions()
    {
        $submissions = Submission::with('faculty')
            ->where('faculty_id', Auth::user()->faculty_id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('fakultas.submissions.index', compact('submissions'));
    }

    public function createSubmission()
    {
        return view('fakultas.submissions.create');
    }

    public function storeSubmission(Request $request)
    {
        $request->validate([
            'event_date' => 'required|date|after:today',
            'description' => 'required|string|min:20',
        ]);

        $submission = Submission::create([
            'faculty_id' => Auth::user()->faculty_id,
            'user_id' => Auth::id(),
            'event_date' => $request->event_date,
            'description' => $request->description,
            'status' => 'pending',
        ]);

        // Kirim email ke admin perpus
        $adminPerpus = User::where('role', 'perpus')->first();
        if ($adminPerpus) {
            Mail::to($adminPerpus->email)->send(new SubmissionCreated($submission));
        }

        return redirect()->route('fakultas.submissions.index')
            ->with('success', 'Pengajuan berhasil dikirim. Menunggu persetujuan admin perpustakaan.');
    }

    public function reports()
    {
        $reports = Report::with('faculty')
            ->where('faculty_id', Auth::user()->faculty_id)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->paginate(12);

        return view('fakultas.reports.index', compact('reports'));
    }

    public function downloadReport($id)
    {
        $report = Report::with('faculty')
            ->where('id', $id)
            ->where('faculty_id', Auth::user()->faculty_id)
            ->firstOrFail();

        $pdf = Pdf::loadView('pdf.report', compact('report'));
        
        $filename = "Laporan_{$report->faculty->name}_{$report->month}_{$report->year}.pdf";
        return $pdf->download($filename);
    }
}