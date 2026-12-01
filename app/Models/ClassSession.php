<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassSession extends Model
{
    protected $primaryKey = 'sesi';

    public $incrementing = false;

    protected $fillable = [
        'sesi',
        'name',
        'slug',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_session_id', 'sesi');
    }

    public function events()
    {
        return $this->hasMany(ClassEvent::class, 'class_session_id', 'sesi');
    }
}