<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    protected $fillable = [
        'npm',
        'name',
        'email',
        'faculty_id',
        'class_event_id',
        'program_studi',
        'registration_date',
        'file_tugas_url',
        'link_jurnal',
        'absensi',
        'acc',
        'needs_revision',
        'keterangan',
        'is_submitted',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'absensi' => 'boolean',
        'acc' => 'boolean',
        'needs_revision' => 'boolean',
        'is_submitted' => 'boolean',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class, 'faculty_id', 'id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(ClassEvent::class, 'class_event_id', 'id');
    }

    public function classEvent(): BelongsTo
    {
        return $this->belongsTo(ClassEvent::class, 'class_event_id', 'id');
    }

    public function score(): HasOne
    {
        return $this->hasOne(Score::class, 'student_id', 'id');
    }

    public function canBeSubmitted(): bool
    {
        return $this->absensi && $this->acc && !$this->is_submitted;
    }

    public function isJournalSearch(): bool
    {
        return $this->event
            && $this->event->classSession
            && $this->event->classSession->slug === 'journal_search';
    }

    public function isPublishJournal(): bool
    {
        return $this->event
            && $this->event->classSession
            && $this->event->classSession->slug === 'how_to_publish_journal';
    }
}