{{-- ============================================ --}}
{{-- FILE: resources/views/perpus/scores/import.blade.php --}}
{{-- ============================================ --}}
@extends('layouts.admin')

@section('title', 'Upload Nilai')
@section('page-title', 'Upload Data Nilai')

@section('sidebar')
    <a href="{{ route('perpus.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">📊 Dashboard</a>
    <a href="{{ route('perpus.students.index') }}" class="block px-4 py-2 hover:bg-blue-700">👥 Data Mahasiswa</a>
    <a href="{{ route('perpus.students.import.form') }}" class="block px-4 py-2 hover:bg-blue-700">📤 Upload Pendaftar</a>
    <a href="{{ route('perpus.scores.import.form') }}" class="block px-4 py-2 bg-blue-900">📝 Upload Nilai</a>
    <a href="{{ route('perpus.submissions.index') }}" class="block px-4 py-2 hover:bg-blue-700">📅 Validasi Pengajuan</a>
    <a href="{{ route('perpus.complaints.index') }}" class="block px-4 py-2 hover:bg-blue-700">💬 Aduan Mahasiswa</a>
    <a href="{{ route('perpus.reports.index') }}" class="block px-4 py-2 hover:bg-blue-700">📊 Laporan Bulanan</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">📋 Format Excel yang Diharapkan</h3>
        <div class="bg-gray-50 p-4 rounded border">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-3 py-2 text-left">NPM</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-left">Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="px-3 py-2">2021010001</td>
                        <td class="px-3 py-2">Lulus</td>
                        <td class="px-3 py-2">Nilai bagus</td>
                    </tr>
                    <tr class="border-t">
                        <td class="px-3 py-2">2021010002</td>
                        <td class="px-3 py-2">Tidak Lulus</td>
                        <td class="px-3 py-2">Perlu mengulang</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4 space-y-2 text-sm text-gray-600">
            <p>⚠️ Status hanya boleh: <strong>"Lulus"</strong> atau <strong>"Tidak Lulus"</strong></p>
            <p>⚠️ NPM harus sudah terdaftar di sistem</p>
            <p>ℹ️ Upload ulang akan menimpa data nilai sebelumnya</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('perpus.scores.import') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-2">
                    Upload File Excel Nilai <span class="text-red-500">*</span>
                </label>
                <input type="file" 
                       name="file" 
                       accept=".xlsx,.xls,.csv"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
                <p class="text-sm text-gray-500 mt-1">Format: .xlsx, .xls, .csv (Max: 5MB)</p>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                📝 Upload Nilai
            </button>
        </form>
    </div>
</div>
@endsection

