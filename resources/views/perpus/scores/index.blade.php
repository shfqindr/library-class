{{-- ============================================ --}}
{{-- FILE: resources/views/perpus/submissions/index.blade.php --}}
{{-- ============================================ --}}
@extends('layouts.admin')

@section('title', 'Validasi Pengajuan')
@section('page-title', 'Validasi Pengajuan Fakultas')

@section('sidebar')
    <a href="{{ route('perpus.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">📊 Dashboard</a>
    <a href="{{ route('perpus.students.index') }}" class="block px-4 py-2 hover:bg-blue-700">👥 Data Mahasiswa</a>
    <a href="{{ route('perpus.students.import.form') }}" class="block px-4 py-2 hover:bg-blue-700">📤 Upload Pendaftar</a>
    <a href="{{ route('perpus.scores.import.form') }}" class="block px-4 py-2 hover:bg-blue-700">📝 Upload Nilai</a>
    <a href="{{ route('perpus.submissions.index') }}" class="block px-4 py-2 bg-blue-900">📅 Validasi Pengajuan</a>
    <a href="{{ route('perpus.complaints.index') }}" class="block px-4 py-2 hover:bg-blue-700">💬 Aduan Mahasiswa</a>
    <a href="{{ route('perpus.reports.index') }}" class="block px-4 py-2 hover:bg-blue-700">📊 Laporan Bulanan</a>
@endsection

@section('content')
<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fakultas</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Acara</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tgl Pengajuan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($submissions as $submission)
            <tr class="{{ $submission->status === 'pending' ? 'bg-yellow-50' : '' }}">
                <td class="px-5 py-3 whitespace-nowrap">
                    {{ $submission->faculty->name }}
                    <div class="text-xs text-gray-500">oleh: {{ $submission->user->name }}</div>
                </td>
                <td class="px-5 py-3 whitespace-nowrap">
                    {{ $submission->event_date->format('d M Y') }}
                </td>
                <td class="px-5 py-3 whitespace-nowrap">
                    @if($submission->status === 'pending')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">
                            ⏳ Pending
                        </span>
                    @elseif($submission->status === 'approved')
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">
                            ✅ Disetujui
                        </span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">
                            ❌ Ditolak
                        </span>
                    @endif
                </td>
                <td class="px-5 py-3 whitespace-nowrap text-sm text-gray-500">
                    {{ $submission->created_at->format('d M Y') }}
                </td>
                <td class="px-5 py-3 whitespace-nowrap">
                    <a href="{{ route('perpus.submissions.show', $submission->id) }}" 
                       class="text-blue-600 hover:underline text-sm">
                        Detail & Validasi
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-3 text-center text-gray-500">
                    Belum ada pengajuan dari fakultas.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $submissions->links() }}
</div>
@endsection