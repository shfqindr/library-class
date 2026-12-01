<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Library Class</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #2563eb;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            color: #64748b;
            margin: 5px 0;
        }
        .info-box {
            background: #f8fafc;
            padding: 15px;
            border-left: 4px solid #2563eb;
            margin-bottom: 20px;
        }
        .info-box table {
            width: 100%;
        }
        .info-box td {
            padding: 5px 0;
        }
        .info-box td:first-child {
            font-weight: bold;
            width: 200px;
        }
        .stats {
            margin-top: 30px;
        }
        .stats table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .stats th, .stats td {
            border: 1px solid #e2e8f0;
            padding: 12px;
            text-align: left;
        }
        .stats th {
            background: #2563eb;
            color: white;
        }
        .stats tr:nth-child(even) {
            background: #f8fafc;
        }
        .number {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
        }
        .passed {
            color: #10b981;
        }
        .failed {
            color: #ef4444;
        }
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 LAPORAN BULANAN LIBRARY CLASS</h1>
        <p>{{ $report->faculty->name }}</p>
        <p>Periode: {{ DateTime::createFromFormat('!m', $report->month)->format('F') }} {{ $report->year }}</p>
    </div>
    
    <div class="info-box">
        <table>
            <tr>
                <td>Fakultas</td>
                <td>: {{ $report->faculty->name }}</td>
            </tr>
            <tr>
                <td>Bulan/Tahun</td>
                <td>: {{ DateTime::createFromFormat('!m', $report->month)->format('F') }} {{ $report->year }}</td>
            </tr>
            <tr>
                <td>Tanggal Generate</td>
                <td>: {{ $report->generated_at ? $report->generated_at->format('d F Y H:i') : '-' }}</td>
            </tr>
        </table>
    </div>
    
    <div class="stats">
        <h3>Statistik Peserta</h3>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th style="text-align: center;">Jumlah</th>
                    <th style="text-align: center;">Persentase</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Total Pendaftar</td>
                    <td class="number">{{ $report->total_registrants }}</td>
                    <td class="number">100%</td>
                </tr>
                <tr>
                    <td>Lulus</td>
                    <td class="number passed">{{ $report->total_passed }}</td>
                    <td class="number passed">
                        @if($report->total_registrants > 0)
                            {{ round(($report->total_passed / $report->total_registrants) * 100, 1) }}%
                            @else
                        0%
                    @endif
                </td>
            </tr>
            <tr>
                <td>Tidak Lulus</td>
                <td class="number failed">{{ $report->total_failed }}</td>
                <td class="number failed">
                    @if($report->total_registrants > 0)
                        {{ round(($report->total_failed / $report->total_registrants) * 100, 1) }}%
                    @else
                        0%
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div class="footer">
    <p>Dokumen ini digenerate otomatis oleh Library Class System</p>
    <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
</div>