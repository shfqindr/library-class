<?php

namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubmissionResponded extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;

    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function build()
    {
        $subject = $this->submission->status === 'approved' 
            ? 'Pengajuan Anda Disetujui' 
            : 'Pengajuan Anda Ditolak';

        return $this->subject($subject)
                    ->view('emails.submission-responded')
                    ->with([
                        'status' => $this->submission->status,
                        'eventDate' => $this->submission->event_date->format('d F Y'),
                        'adminResponse' => $this->submission->admin_response,
                        'respondedAt' => $this->submission->responded_at->format('d F Y H:i'),
                    ]);
    }
}
