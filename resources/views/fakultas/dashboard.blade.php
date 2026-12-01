{{-- resources/views/fakultas/dashboard.blade.php --}}
@extends('layouts.admin')

@section('title', 'Dashboard Admin Fakultas')
@section('page-title', 'Dashboard')

@section('sidebar')
    <a href="{{ route('fakultas.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">
        📊 Dashboard
    </a>
    <a href="{{ route('fakultas.submissions.index') }}" class="block px-4 py-2 hover:bg-blue-700">
        📅 Pengajuan Jadwal
    </a>
    <a href="{{ route('fakultas.reports.index') }}" class="block px-4 py-2 hover:bg-blue-700">
        📄 Laporan Bulanan
    </a>
@endsection

@section('content')
<div class="grid md:grid-cols-3 gap-6 mb-8">
    <!-- Pending Card -->
    <div class="bg-yellow-100 border border-yellow-300 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-800 text-sm font-semibold">Pending</p>
                <p class="text-3xl font-bold text-yellow-900">{{ $stats['pending'] }}</p>
            </div>
            <div class="text-4xl">⏳</div>
        </div>
    </div>

    <!-- Approved Card -->
    <div class="bg-green-100 border border-green-300 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-800 text-sm font-semibold">Disetujui</p>
                <p class="text-3xl font-bold text-green-900">{{ $stats['approved'] }}</p>
            </div>
            <div class="text-4xl">✅</div>
        </div>
    </div>

    <!-- Rejected Card -->
    <div class="bg-red-100 border border-red-300 rounded-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-800 text-sm font-semibold">Ditolak</p>
                <p class="text-3xl font-bold text-red-900">{{ $stats['rejected'] }}</p>
            </div>
            <div class="text-4xl">❌</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold mb-4">Menu Cepat</h2>
    <div class="grid md:grid-cols-2 gap-4">
        <a href="{{ route('fakultas.submissions.create') }}" 
           class="bg-blue-600 text-white p-4 rounded-lg hover:bg-blue-700 text-center">
            ➕ Buat Pengajuan Baru
        </a>
        <a href="{{ route('fakultas.reports.index') }}" 
           class="bg-green-600 text-white p-4 rounded-lg hover:bg-green-700 text-center">
            📊 Lihat Laporan
        </a>
    </div>
</div>
@endsection

{{-- resources/views/fakultas/submissions/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Daftar Pengajuan')
@section('page-title', 'Pengajuan Jadwal Library Class')

@section('sidebar')
    <a href="{{ route('fakultas.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">
        📊 Dashboard
    </a>
    <a href="{{ route('fakultas.submissions.index') }}" class="block px-4 py-2 bg-blue-900 hover:bg-blue-700">
        📅 Pengajuan Jadwal
    </a>
    <a href="{{ route('fakultas.reports.index') }}" class="block px-4 py-2 hover:bg-blue-700">
        📄 Laporan Bulanan
    </a>
@endsection

@section('content')
<div class="mb-6">
    <a href="{{ route('fakultas.submissions.create') }}" 
       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
        ➕ Buat Pengajuan Baru
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Acara</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Pengajuan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($submissions as $submission)
            <tr>
                <td class="px-5 py-3 whitespace-nowrap">
                    {{ $submission->event_date->format('d M Y') }}
                </td>
                <td class="px-5 py-3">
                    {{ Str::limit($submission->description, 50) }}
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
                    <button @click="showDetail{{ $submission->id }} = !showDetail{{ $submission->id }}" 
                            class="text-blue-600 hover:underline text-sm"
                            x-data="{ showDetail{{ $submission->id }}: false }">
                        Detail
                    </button>
                </td>
            </tr>
            <!-- Detail Row (Hidden by default) -->
            <tr x-show="showDetail{{ $submission->id }}" 
                x-data="{ showDetail{{ $submission->id }}: false }"
                style="display: none;"
                class="bg-gray-50">
                <td colspan="5" class="px-5 py-3">
                    <div class="border-l-4 border-blue-500 pl-4">
                        <p class="font-semibold mb-2">Keterangan Lengkap:</p>
                        <p class="text-gray-700 mb-4">{{ $submission->description }}</p>
                        
                        @if($submission->admin_response)
                            <p class="font-semibold mb-2">Balasan Admin:</p>
                            <p class="text-gray-700">{{ $submission->admin_response }}</p>
                            <p class="text-sm text-gray-500 mt-2">
                                Dibalas pada: {{ $submission->responded_at->format('d M Y H:i') }}
                            </p>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-3 text-center text-gray-500">
                    Belum ada pengajuan. <a href="{{ route('fakultas.submissions.create') }}" class="text-blue-600 hover:underline">Buat pengajuan pertama</a>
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

{{-- resources/views/fakultas/submissions/create.blade.php --}}
@extends('layouts.admin')

@section('title', 'Buat Pengajuan')
@section('page-title', 'Buat Pengajuan Jadwal Baru')

@section('sidebar')
    <a href="{{ route('fakultas.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">
        📊 Dashboard
    </a>
    <a href="{{ route('fakultas.submissions.index') }}" class="block px-4 py-2 bg-blue-900 hover:bg-blue-700">
        📅 Pengajuan Jadwal
    </a>
    <a href="{{ route('fakultas.reports.index') }}" class="block px-4 py-2 hover:bg-blue-700">
        📄 Laporan Bulanan
    </a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('fakultas.submissions.store') }}">
            @csrf

            <div class="mb-6">
                <label for="event_date" class="block text-gray-700 font-semibold mb-2">
                    Tanggal Acara <span class="text-red-500">*</span>
                </label>
                <input type="date" 
                       id="event_date" 
                       name="event_date" 
                       min="{{ now()->addDay()->format('Y-m-d') }}"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('event_date') border-red-500 @enderror"
                       value="{{ old('event_date') }}"
                       required>
                @error('event_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-semibold mb-2">
                    Keterangan Acara <span class="text-red-500">*</span>
                </label>
                <textarea id="description" 
                          name="description" 
                          rows="6"
                          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 @error('description') border-red-500 @enderror"
                          placeholder="Jelaskan detail acara, jumlah peserta, kebutuhan ruangan, dll (minimal 20 karakter)"
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                        class="flex-1 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">
                    📤 Kirim Pengajuan
                </button>
                <a href="{{ route('fakultas.submissions.index') }}" 
                   class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-400 text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection