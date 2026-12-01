{{-- ============================================ --}}
{{-- FILE: resources/views/fakultas/reports/index.blade.php --}}
{{-- ============================================ --}}
@extends('layouts.admin')

@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Bulanan Fakultas')

@section('sidebar')
    <a href="{{ route('fakultas.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">
        📊 Dashboard
    </a>
    <a href="{{ route('fakultas.submissions.index') }}" class="block px-4 py-2 hover:bg-blue-700">
        📅 Pengajuan Jadwal
    </a>
    <a href="{{ route('fakultas.reports.index') }}" class="block px-4 py-2 bg-blue-900">
        📄 Laporan Bulanan
    </a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Periode</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Pendaftar</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lulus</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tidak Lulus</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($reports as $report)
            <tr>
                <td class="px-5 py-3 whitespace-nowrap font-semibold">
                    {{ DateTime::createFromFormat('!m', $report->month)->format('F') }} {{ $report->year }}
                </td>
                <td class="px-5 py-3 whitespace-nowrap text-center">
                    {{ $report->total_registrants }}
                </td>
                <td class="px-5 py-3 whitespace-nowrap text-center text-green-600 font-semibold">
                    {{ $report->total_passed }}
                </td>
                <td class="px-5 py-3 whitespace-nowrap text-center text-red-600 font-semibold">
                    {{ $report->total_failed }}
                </td>
                <td class="px-5 py-3 whitespace-nowrap">
                    <a href="{{ route('fakultas.reports.download', $report->id) }}" 
                       class="text-blue-600 hover:underline text-sm">
                        📥 Download PDF
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-3 text-center text-gray-500">
                    Belum ada laporan untuk fakultas Anda.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $reports->links() }}
</div>
@endsection

{{-- ============================================ --}}
{{-- FILE: resources/views/pdf/certificate.blade.php --}}
{{-- ============================================ --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Library Class</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            font-family: 'Times New Roman', serif;
            margin: 0;
            padding: 0;
        }
        .certificate {
            width: 297mm;
            height: 210mm;
            padding: 40px;
            box-sizing: border-box;
            border: 15px solid #2563eb;
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            position: relative;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            font-size: 48px;
            color: #2563eb;
            margin: 0;
            letter-spacing: 3px;
        }
        .header p {
            font-size: 20px;
            color: #64748b;
            margin: 10px 0;
        }
        .content {
            text-align: center;
            margin: 60px 0;
        }
        .content .label {
            font-size: 18px;
            color: #64748b;
            margin-bottom: 10px;
        }
        .content .name {
            font-size: 42px;
            font-weight: bold;
            color: #1e293b;
            margin: 20px 0;
            text-transform: uppercase;
        }
        .content .npm {
            font-size: 24px;
            color: #475569;
            margin: 10px 0;
        }
        .content .faculty {
            font-size: 20px;
            color: #64748b;
            margin: 10px 0;
        }
        .footer {
            position: absolute;
            bottom: 40px;
            left: 0;
            right: 0;
            text-align: center;
        }
        .footer .cert-number {
            font-size: 14px;
            color: #94a3b8;
            margin-bottom: 20px;
        }
        .footer .date {
            font-size: 16px;
            color: #64748b;
        }
        .decoration {
            position: absolute;
            width: 100px;
            height: 100px;
            background: #dbeafe;
            border-radius: 50%;
            opacity: 0.3;
        }
        .decoration.top-left {
            top: -50px;
            left: -50px;
        }
        .decoration.bottom-right {
            bottom: -50px;
            right: -50px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="decoration top-left"></div>
        <div class="decoration bottom-right"></div>
        
        <div class="header">
            <h1>SERTIFIKAT</h1>
            <p>LIBRARY CLASS TRAINING</p>
        </div>
        
        <div class="content">
            <div class="label">Diberikan kepada:</div>
            <div class="name">{{ $student->name }}</div>
            <div class="npm">NPM: {{ $student->npm }}</div>
            <div class="faculty">{{ $student->faculty->name }}</div>
            
            <p style="margin-top: 40px; font-size: 18px; color: #64748b; line-height: 1.6;">
                Telah mengikuti program Library Class dengan baik
            </p>
        </div>
        
        <div class="footer">
            <div class="cert-number">
                Nomor Sertifikat: {{ $certificate_number }}
            </div>
            <div class="date">
                Diterbitkan pada: {{ now()->format('d F Y') }}
            </div>
        </div>
    </div>
</body>
</html>

{{-- ============================================ --}}
{{-- FILE: resources/views/pdf/report.blade.php --}}
{{-- ============================================ --}}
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
</body>
</html>