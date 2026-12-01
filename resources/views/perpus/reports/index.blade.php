@extends('layouts.admin')

@section('title','Laporan')
@section('page-title','Laporan Data')

@section('sidebar')

<a href="{{ route('perpus.dashboard') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
   Dashboard
</a>

<a href="{{ route('perpus.students.index') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
   Data Mahasiswa
</a>

<a href="{{ route('perpus.students.import.form') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
   Upload Pendaftar
</a>

<a href="{{ route('perpus.complaints.index') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
   Aduan Mahasiswa
</a>

<a href="{{ route('perpus.certificates.index') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
    Edit Sertifikat
</a>

<a href="{{ route('perpus.users.index') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
   Registrasi Akun
</a>

<a href="{{ route('perpus.reports.index') }}"
   class="block px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700 font-medium">
   Laporan Bulanan
</a>

@endsection

@section('content')

<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 max-w-3xl">

<form method="POST" action="{{ route('perpus.reports.export') }}" class="space-y-6">
@csrf

<div>
<label class="block text-sm font-medium text-slate-600 mb-2">
Jenis Laporan
</label>

<select name="type" required
        class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500">
    <option value="">-- Pilih Jenis --</option>
    <option value="faculty">Per Fakultas</option>
    <option value="class">Per Kelas</option>
    <option value="date">Per Tanggal</option>
</select>
</div>

<div>
<label class="block text-sm font-medium text-slate-600 mb-2">
Fakultas (opsional)
</label>

<select name="faculty_id"
        class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm">
    <option value="">-- Semua Fakultas --</option>
    @foreach($faculties as $faculty)
        <option value="{{ $faculty->id }}">
            {{ $faculty->name }}
        </option>
    @endforeach
</select>
</div>

<div>
<label class="block text-sm font-medium text-slate-600 mb-2">
Jenis Kelas (opsional)
</label>

<select name="class_session_id"
        class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm">
    <option value="">-- Semua Kelas --</option>
    @foreach($classSessions as $session)
        <option value="{{ $session->id }}">
            {{ $session->name }}
        </option>
    @endforeach
</select>
</div>

<div>
<label class="block text-sm font-medium text-slate-600 mb-2">
Tanggal (opsional)
</label>

<input type="date"
       name="class_date"
       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm">
</div>

<button type="submit"
        class="w-full bg-emerald-600 text-white py-3 rounded-lg font-semibold hover:bg-emerald-700">
    Export Excel
</button>

</form>

</div>

@endsection