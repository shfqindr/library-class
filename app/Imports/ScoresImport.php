<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\Score;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ScoresImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $student = Student::where('npm', $row['npm'])->first();

        if (!$student) {
            return null;
        }

        $status = strtolower(trim($row['status']));
        $status = ($status === 'lulus' || $status === 'l') ? 'lulus' : 'tidak_lulus';

        return Score::updateOrCreate(
            [
                'student_id' => $student->id,
                'npm' => $student->npm,
            ],
            [
                'status' => $status,
                'notes' => $row['catatan'] ?? null,
                'is_downloaded' => false,
                'certificate_number' => null,
                'downloaded_at' => null,
            ]
        );
    }

    public function rules(): array
    {
        return [
            'npm' => 'required|string',
            'status' => 'required|string',
        ];
    }
}