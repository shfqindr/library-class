<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    protected $fillable = [
        'faculty_id',
        'month',
        'year',
        'total_registrants',
        'total_passed',
        'total_failed',
        'generated_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public static function generateForFaculty(int $facultyId, int $month, int $year)
    {
        $students = Student::where('faculty_id', $facultyId)
            ->whereMonth('registration_date', $month)
            ->whereYear('registration_date', $year)
            ->get();

        $totalRegistrants = $students->count();
        $totalPassed = Score::whereIn('student_id', $students->pluck('id'))
            ->where('status', 'lulus')
            ->count();
        $totalFailed = Score::whereIn('student_id', $students->pluck('id'))
            ->where('status', 'tidak_lulus')
            ->count();

        return self::updateOrCreate(
            [
                'faculty_id' => $facultyId,
                'month' => $month,
                'year' => $year,
            ],
            [
                'total_registrants' => $totalRegistrants,
                'total_passed' => $totalPassed,
                'total_failed' => $totalFailed,
                'generated_at' => now(),
            ]
        );
    }
}
