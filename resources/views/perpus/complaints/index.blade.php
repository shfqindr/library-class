@extends('layouts.admin')

@section('title', 'Aduan Mahasiswa')
@section('page-title', 'Aduan Mahasiswa')

@section('sidebar')

<a href="{{ route('perpus.dashboard') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
    Dashboard
</a>

<a href="{{ route('perpus.students.index') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
    Data Mahasiswa
</a>

<a href="{{ route('perpus.students.import.form') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
    Upload Pendaftar
</a>

<a href="{{ route('perpus.complaints.index') }}"
   class="block px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg font-medium">
    Aduan Mahasiswa
</a>

@if(auth()->user()->role === 'perpus')

    <a href="{{ route('perpus.certificates.index') }}"
       class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
        Edit Sertifikat
    </a>

    <a href="{{ route('perpus.users.index') }}"
       class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
        Registrasi Akun
    </a>

    <a href="{{ route('perpus.reports.index') }}"
       class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
        Laporan Bulanan
    </a>

@endif

@endsection
@section('content')

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">

    <div class="p-6 border-b border-slate-100">
        <h2 class="text-lg font-semibold text-slate-700">
            Daftar Aduan Mahasiswa
        </h2>
        <p class="text-sm text-slate-500">
            Kelola dan tandai aduan yang telah diselesaikan.
        </p>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="px-6 py-3 text-left">Mahasiswa</th>
                    <th class="px-6 py-3 text-left">Fakultas</th>
                    <th class="px-6 py-3 text-left">Pesan</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
            @forelse($complaints as $complaint)

                <tr class="hover:bg-slate-50 transition">

                    <!-- Nama -->
                    <td class="px-5 py-3">
                        <div class="font-medium text-slate-700 truncate max-w-[200px]"
                             title="{{ $complaint->name }}">
                             {{ $complaint->student->name }}
                        </div>
                        <div class="text-xs text-slate-400 font-mono">
                            {{ $complaint->student->npm }}
                        </div>
                    </td>

                    <!-- Fakultas -->
                    <td class="px-5 py-3 text-slate-600">
                        {{ $complaint->faculty->name }}
                    </td>

                    <!-- Pesan -->
                    <td class="px-5 py-3 max-w-[300px]">
                        <p class="text-slate-600 truncate"
                           title="{{ $complaint->message }}">
                            {{ Str::limit($complaint->message, 100) }}
                        </p>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $complaint->created_at->diffForHumans() }}
                        </p>
                    </td>

                    <!-- Status -->
                    <td class="px-5 py-3 text-center">
                        @if($complaint->status === 'pending')
                            <span class="px-3 py-1 text-xs font-medium bg-amber-100 text-amber-700 rounded-full">
                                Pending
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs font-medium bg-emerald-100 text-emerald-700 rounded-full">
                                Selesai
                            </span>
                        @endif
                    </td>

                    <td class="px-5 py-3 text-center">
    <div x-data="{ open: false, openEdit: false }" class="flex justify-center gap-2">

        <!-- Tombol Edit -->
        <button @click="openEdit = true"
            class="px-3 py-1 text-xs bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Edit Data
        </button>

        <!-- Tombol Resolve -->
        <button @click="open = true"
            class="px-3 py-1 text-xs bg-emerald-600 text-white rounded-md hover:bg-emerald-700">
            Tandai Selesai
        </button>

        <!-- Modal Edit -->
        <div x-show="openEdit" x-cloak
             class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">

            <div class="bg-white rounded-2xl p-6 w-96 shadow-lg">

                <h3 class="text-lg font-semibold mb-4">Edit Data Mahasiswa</h3>

                <form method="POST"
                      action="{{ route('perpus.students.update', $complaint->student->id) }}">
                    @csrf
                    @method('PUT')

                    <input type="text" name="name"
                           value="{{ $complaint->student->name }}"
                           class="w-full border rounded-xl p-2 mb-3">

                    <input type="text" name="npm"
                           value="{{ $complaint->student->npm }}"
                           class="w-full border rounded-xl p-2 mb-3">

                    <div class="flex gap-3">
                        <button type="submit"
                            class="flex-1 bg-blue-600 text-white py-2 rounded-xl">
                            Simpan
                        </button>

                        <button type="button"
                            @click="openEdit = false"
                            class="flex-1 bg-slate-200 py-2 rounded-xl">
                            Batal
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Modal Resolve -->
        <div x-show="open" x-cloak
             class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">

            <div class="bg-white rounded-2xl p-6 w-96 shadow-lg">

                <h3 class="text-lg font-semibold mb-4">Tandai Aduan Selesai</h3>

                <form method="POST"
                      action="{{ route('perpus.complaints.resolve', $complaint->id) }}">
                    @csrf

                    <textarea name="admin_notes"
                              class="w-full border rounded-xl p-2 mb-3"></textarea>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="flex-1 bg-emerald-600 text-white py-2 rounded-xl">
                            Konfirmasi
                        </button>

                        <button type="button"
                            @click="open = false"
                            class="flex-1 bg-slate-200 py-2 rounded-xl">
                            Batal
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</td>

                </tr>

            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                        Belum ada aduan dari mahasiswa.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100">
        {{ $complaints->links() }}
    </div>

</div>

@endsection