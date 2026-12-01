{{-- ============================================ --}}
{{-- FILE: resources/views/perpus/dashboard.blade.php --}}
{{-- ============================================ --}}

@extends('layouts.admin')

@section('title', 'Dashboard Perpus')
@section('page-title', 'Dashboard')

@section('sidebar')

@php $role = auth()->user()->role; @endphp

{{-- DASHBOARD (SEMUA ROLE) --}}
<a href="{{ route('dashboard') }}"
   class="block px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg font-medium
   {{ request()->routeIs('dashboard') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
    Dashboard
</a>

{{-- SHARED MENU --}}
<a href="{{ route('perpus.students.index') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.students.*') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
    Data Mahasiswa
</a>

<a href="{{ route('perpus.students.import.form') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.students.import.*') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
    Upload Pendaftar
</a>

<a href="{{ route('perpus.complaints.index') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.complaints.*') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
    Aduan Mahasiswa
</a>

{{-- 🔥 ADMIN ONLY --}}
@if($role === 'perpus')


    <a href="{{ route('perpus.users.index') }}"
       class="block px-4 py-2 rounded-lg
       {{ request()->routeIs('perpus.users.*') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
        Registrasi Akun
    </a>

    <a href="{{ route('perpus.reports.index') }}"
       class="block px-4 py-2 rounded-lg
       {{ request()->routeIs('perpus.reports.*') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
        Laporan Bulanan
    </a>

    <a href="{{ route('perpus.certificates.index') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.complaints.*') ? 'bg-green-100 text-green-700' : 'hover:bg-green-50' }}">
    Edit Sertifikat
</a>

@endif

@endsection

@section('content')

<!-- ===================== -->
<!-- STATISTICS CARDS -->
<!-- ===================== -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">

    <div class="bg-white rounded-2xl shadow-sm p-6">
        <p class="text-gray-500 text-sm">Total Mahasiswa</p>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">
            {{ $stats['total_students'] }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm">Lulus</p>
        <h2 class="text-3xl font-bold text-green-600 mt-2">
            {{ $stats['total_passed'] }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-red-500">
        <p class="text-gray-500 text-sm">Tidak Lulus</p>
        <h2 class="text-3xl font-bold text-red-500 mt-2">
            {{ $stats['total_failed'] }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border-l-4 border-indigo-500">
        <p class="text-gray-500 text-sm">Sertifikat Terunduh</p>
        <h2 class="text-3xl font-bold text-indigo-600 mt-2">
            {{ $stats['total_downloaded'] }}
        </h2>
    </div>

</div>



<!-- ===================== -->
<!-- ALERT SECTION -->
<!-- ===================== -->
<div class="grid md:grid-cols-2 gap-6 mb-10">

    <div class="bg-green-50 border border-green-100 rounded-2xl p-6">
        <p class="text-sm font-medium text-green-700">
            {{ $stats['pending_submissions'] }} pengajuan akun menunggu validasi
        </p>
    </div>

    <div class="bg-orange-50 border border-orange-100 rounded-2xl p-6">
        <p class="text-sm font-medium text-orange-700">
            {{ $stats['pending_complaints'] }} aduan belum diselesaikan
        </p>
    </div>

</div>



<!-- ===================== -->
<!-- BAR CHART SECTION -->
<!-- ===================== -->
<div class="bg-white rounded-2xl shadow-sm p-5">
    <h2 class="text-lg font-semibold text-gray-700 mb-6">
        Jumlah Pendaftar per Fakultas
    </h2>

    <div class="relative h-80 w-full">
    <canvas id="facultyChart"></canvas>
</div>

@endsection



@push('scripts')
<script>
const ctx = document.getElementById('facultyChart').getContext('2d');
const facultiesData = @json($facultiesData);

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: facultiesData.map(f => f.name),
        datasets: [{
            data: facultiesData.map(f => f.students_count),
            backgroundColor: '#16a34a',
            borderRadius: 8,
            barThickness: 35
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f1f5f9'
                },
                ticks: {
                    stepSize: 50 // 🔥 Interval 50
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endpush