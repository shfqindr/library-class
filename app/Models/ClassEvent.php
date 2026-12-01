<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassEvent extends Model
{
    protected $fillable = [
        'class_session_id',
        'class_date',
        'sesi',
    ];

    public function classSession()
    {
        return $this->belongsTo(ClassSession::class, 'class_session_id', 'sesi');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_event_id', 'id');
    }
}