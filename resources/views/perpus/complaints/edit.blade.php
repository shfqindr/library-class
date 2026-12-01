@extends('layouts.admin')

@section('title', 'Edit Aduan Mahasiswa')
@section('page-title', 'Edit Aduan Mahasiswa')

@section('sidebar')
<a href="{{ route('perpus.dashboard') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
    Dashboard
</a>

<a href="{{ route('perpus.complaints.index') }}"
   class="block px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg font-medium">
    Aduan Mahasiswa
</a>
@endsection

@section('content')

<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">

        <h2 class="text-lg font-semibold text-slate-700 mb-6">
            Perbaiki Data Mahasiswa
        </h2>

        <!-- INFORMASI ADUAN -->
        <div class="bg-slate-50 rounded-xl p-4 mb-6 text-sm text-slate-600 space-y-2">
            <div>
                <span class="font-medium text-slate-700">NPM:</span>
                {{ $complaint->npm }}
            </div>

            <div>
                <span class="font-medium text-slate-700">Pesan Aduan:</span>
                <p class="italic text-slate-500 mt-1">
                    "{{ $complaint->message }}"
                </p>
            </div>
        </div>

        <!-- FORM -->
        <form method="POST"
              action="{{ route('perpus.complaints.update', $complaint->id) }}"
              class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Lama -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Nama Lama
                </label>

                <input type="text"
                       value="{{ $student?->name ?? '-' }}"
                       readonly
                       class="w-full border border-slate-300 bg-slate-100 px-4 py-2 rounded-xl text-slate-500">
            </div>

            <!-- Nama Baru -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Nama Baru <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $student?->name) }}"
                       required
                       class="w-full border border-slate-300 px-4 py-2 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:outline-none">

                @error('name')
                    <p class="text-sm text-red-600 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- ACTION -->
            <div class="flex justify-between items-center pt-4">

                <a href="{{ route('perpus.complaints.index') }}"
                   class="text-slate-500 hover:text-emerald-600 text-sm transition">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-emerald-600 text-white px-6 py-2 rounded-xl font-medium hover:bg-emerald-700 transition">
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection