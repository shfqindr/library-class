@extends('layouts.admin')

@section('title', 'Edit Profile')
@section('page-title', 'Edit Profile')

@section('sidebar')

<a href="{{ route('perpus.dashboard') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.dashboard') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
    Dashboard
</a>

<a href="{{ route('perpus.students.index') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.students.index') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
    Data Mahasiswa
</a>

<a href="{{ route('perpus.students.import.form') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.students.import.*') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
    Upload Pendaftar
</a>

<a href="{{ route('perpus.complaints.index') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('perpus.complaints.*') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
    Aduan Mahasiswa
</a>

@if(auth()->user()->role === 'perpus')

    <a href="{{ route('perpus.certificates.index') }}"
       class="block px-4 py-2 rounded-lg
       {{ request()->routeIs('perpus.certificates.*') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
        Edit Sertifikat
    </a>

    <a href="{{ route('perpus.users.index') }}"
       class="block px-4 py-2 rounded-lg
       {{ request()->routeIs('perpus.users.*') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
        Registrasi Akun
    </a>

    <a href="{{ route('perpus.reports.index') }}"
       class="block px-4 py-2 rounded-lg
       {{ request()->routeIs('perpus.reports.*') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
        Laporan Bulanan
    </a>

@endif

<hr class="my-2">

<a href="{{ route('profile.edit') }}"
   class="block px-4 py-2 rounded-lg
   {{ request()->routeIs('profile.edit') ? 'bg-emerald-100 text-emerald-700 font-medium' : 'hover:bg-emerald-50' }}">
    Edit Profile
</a>

@endsection

@section('content')

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- ================= PROFIL SECTION ================= --}}
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-full">

            <h2 class="text-lg font-semibold text-slate-700 mb-4">
                Informasi Profil
            </h2>

            {{-- NAME --}}
            <div class="mb-4">
                <label class="block text-sm text-slate-600 mb-1">Nama</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', auth()->user()->name) }}"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            {{-- EMAIL --}}
            <div class="mb-4">
                <label class="block text-sm text-slate-600 mb-1">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email', auth()->user()->email) }}"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            {{-- ROLE --}}
            <div class="mb-6">
                <label class="block text-sm text-slate-600 mb-1">Role</label>
                <input type="text"
                       value="{{ auth()->user()->role }}"
                       disabled
                       class="w-full bg-slate-100 border border-slate-300 rounded-lg px-4 py-2 text-sm">
            </div>

            <button
                class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">
                Simpan Profil
            </button>

        </div>
    </form>

    {{-- ================= PASSWORD SECTION ================= --}}
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 h-full">

            <h2 class="text-lg font-semibold text-slate-700 mb-4">
                Ubah Password
            </h2>

            <p class="text-sm text-slate-500 mb-4">
                Gunakan password yang kuat dan jangan dibagikan ke orang lain.
            </p>

            {{-- CURRENT PASSWORD --}}
            <div class="mb-4">
                <label class="block text-sm text-slate-600 mb-1">Password Lama</label>
                <input type="password"
                       name="current_password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            {{-- NEW PASSWORD --}}
            <div class="mb-4">
                <label class="block text-sm text-slate-600 mb-1">Password Baru</label>
                <input type="password"
                       name="password"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            {{-- CONFIRM PASSWORD --}}
            <div class="mb-6">
                <label class="block text-sm text-slate-600 mb-1">Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <button
                class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-black">
                Ubah Password
            </button>

        </div>

    </form>

</div>

@endsection