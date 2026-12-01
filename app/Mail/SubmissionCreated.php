<?php

// ============================================
// FILE: app/Mail/SubmissionCreated.php
// ============================================
namespace App\Mail;

use App\Models\Submission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubmissionCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $submission;

    public function __construct(Submission $submission)
    {
        $this->submission = $submission;
    }

    public function build()
    {
        return $this->subject('Pengajuan Jadwal Library Class Baru')
                    ->view('emails.submission-created')
                    ->with([
                        'facultyName' => $this->submission->faculty->name,
                        'eventDate' => $this->submission->event_date->format('d F Y'),
                        'description' => $this->submission->description,
                        'submittedBy' => $this->submission->user->name,
                    ]);
    }
}
