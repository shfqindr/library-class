<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReportsExports implements FromCollection, WithHeadings, WithMapping, WithTitle, WithStyles
{
    protected $month;
    protected $year;
    protected $facultyId;

    public function __construct($month = null, $year = null, $facultyId = null)
    {
        $this->month = $month;
        $this->year = $year;
        $this->facultyId = $facultyId;
    }

    public function collection()
    {
        $query = Report::with('faculty');

        if ($this->month) {
            $query->where('month', $this->month);
        }

        if ($this->year) {
            $query->where('year', $this->year);
        }

        if ($this->facultyId) {
            $query->where('faculty_id', $this->facultyId);
        }

        return $query->orderBy('year', 'desc')
                    ->orderBy('month', 'desc')
                    ->get();
    }

    public function headings(): array
    {
        return [
            'Fakultas',
            'Bulan',
            'Tahun',
            'Total Pendaftar',
            'Lulus',
            'Tidak Lulus',
            'Persentase Kelulusan',
            'Tanggal Generate',
        ];
    }

    public function map($report): array
    {
        $passRate = $report->total_registrants > 0 
            ? round(($report->total_passed / $report->total_registrants) * 100, 2) 
            : 0;

        return [
            $report->faculty->name,
            $this->getMonthName($report->month),
            $report->year,
            $report->total_registrants,
            $report->total_passed,
            $report->total_failed,
            $passRate . '%',
            $report->generated_at ? $report->generated_at->format('d M Y H:i') : '-',
        ];
    }

    public function title(): string
    {
        return 'Laporan Library Class';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    private function getMonthName($month)
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return $months[$month] ?? $month;
    }
}