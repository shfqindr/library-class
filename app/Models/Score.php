<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = [
        'student_id',
        'npm',
        'status',
        'notes',
        'certificate_number',
        'is_downloaded',
        'downloaded_at',
        'downloaded_count',
    ];
    protected $casts = [
    'downloaded_at' => 'datetime',
    'created_at'    => 'datetime',
    'updated_at'    => 'datetime',
    ];

    /**
     * Generate nomor sertifikat otomatis
     * Format: 0001/libclassperpus/12-25
     */



    // Relasi (wajib ada)
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
