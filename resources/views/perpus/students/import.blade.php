@extends('layouts.admin')

@section('title', 'Upload Pendaftar')
@section('page-title', 'Upload Data Pendaftar')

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
   class="block px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700 font-medium">
    Upload Pendaftar
</a>

<a href="{{ route('perpus.complaints.index') }}"
   class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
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

<div class="max-w-6xl space-y-6">
<div class="grid grid-cols-2 gap-4">
    {{-- ================= FORM IMPORT ================= --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">

        <h2 class="text-lg font-semibold text-slate-700 mb-6">
            Upload Data Pendaftar
        </h2>

        <form action="{{ route('perpus.students.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
{{-- JENIS KELAS --}}
<div>
    <label class="block text-sm font-medium text-slate-600 mb-2">
        Jenis Kelas
    </label>

    <div class="flex gap-2">
        <select name="class_session_id"
                required
                class="flex-1 border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">

            <option value="">-- Pilih Jenis Kelas --</option>

            @foreach($classSessions as $session)
                <option value="{{ $session->sesi }}"
                    {{ old('class_session_id') == $session->sesi ? 'selected' : '' }}>
                    {{ $session->name }}
                </option>
            @endforeach
        </select>

        <button type="button"
        onclick="openClassModal()"
        class="shrink-0 bg-[#436a32] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#365529] transition">
    + Tambah
</button>

<button type="button"
        onclick="openDeleteClassModal()"
        class="shrink-0 bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 transition">
    Hapus
</button> 

    </div>
</div>

            {{-- TANGGAL KELAS --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Tanggal Pelaksanaan
                </label>

                <input type="date"
                       name="class_date"
                       required
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            {{-- SESI (1-4) --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Sesi 
                </label>

                <select name="sesi"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <option value="">-- Pilih Sesi --</option>
                    <option value="1">Sesi 1</option>
                    <option value="2">Sesi 2</option>
                    <option value="3">Sesi 3</option>
                    <option value="4">Sesi 4</option>
                </select>
            </div>

            {{-- fakultas --}}

           <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Fakultas 
                </label>

                <select name="faculty_id"
                        class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">

                <option value="">-- Pilih Fakultas --</option>

                @foreach ($faculties as $faculty)
                <option value="{{ $faculty->id }}">
                {{ $faculty->name }}
                </option>
                @endforeach

            <option value="gabungan">Gabungan</option>

            </select>

            {{-- FILE EXCEL --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    File Excel
                </label>

                <input type="file"
                       name="file"
                       required
                       accept=".xlsx,.xls,.csv"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm file:bg-emerald-50 file:border-0 file:text-emerald-700 file:px-4 file:py-2 file:rounded-lg">
            </div>

            {{-- SUBMIT --}}
            <button type="submit"
                    class="w-full bg-emerald-600 text-white py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">
                ? Import & Simpan
            </button>

        </form>
    </div>
</div>

    {{-- ================= INFO ================= --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
        <h3 class="text-lg font-semibold text-slate-700 mb-4">
            Ketentuan Upload
        </h3>

        <ul class="text-sm text-slate-600 space-y-2 list-disc list-inside">
            <li>Baris pertama wajib header</li>
            <li>Tidak boleh menambah/mengurangi kolom</li>
            <li>Satu upload hanya untuk satu event (tanggal + sesi)</li>
            <li>Jika upload ganda dengan kombinasi sama, sistem akan menolak</li>
        </ul>
        {{-- GAMBAR CONTOH --}}
<div class="mt-4">
    <img src="{{ asset('images/fileupload.png') }}" 
         alt="Contoh Format Upload"
         class="rounded-lg border border-slate-200 shadow-sm max-w-full">
</div>
        
    </div>

</div>

{{-- MODAL TAMBAH KELAS --}}
<div id="classModal"
     class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4">

        <h2 class="text-lg font-semibold text-slate-700 mb-5">
            Tambah Jenis Kelas
        </h2>

        <form method="POST"
              action="{{ route('perpus.class-sessions.store') }}"
              class="space-y-4">

            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Nama Kelas
                </label>

                <input type="text"
                       name="name"
                       required
                       placeholder="Contoh: Avoid Plagiarism"
                       class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Deskripsi
                </label>

                <textarea name="description"
                          rows="3"
                          placeholder="Deskripsi singkat kelas"
                          class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                        onclick="closeClassModal()"
                        class="px-4 py-2 rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-[#436a32] text-white hover:bg-[#365529]">
                    Simpan Kelas
                </button>
            </div>

        </form>

    </div>
</div>

{{-- MODAL HAPUS KELAS --}}
<div id="deleteClassModal"
     class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md mx-4">

        <h2 class="text-lg font-semibold text-slate-700 mb-5">
            Hapus Jenis Kelas
        </h2>

        <form id="deleteClassForm"
              method="POST"
              class="space-y-4">

            @csrf
            @method('DELETE')

            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Pilih Kelas yang Akan Dihapus
                </label>

                <select id="deleteClassSelect"
                        required
                        class="w-full border border-slate-300 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-red-500 focus:outline-none">

                    <option value="">-- Pilih Jenis Kelas --</option>

                    @foreach($classSessions as $session)
                        <option value="{{ $session->sesi }}">
                            {{ $session->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <p class="text-xs text-red-600">
                Kelas hanya bisa dihapus jika belum memiliki event/jadwal kelas.
            </p>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                        onclick="closeDeleteClassModal()"
                        class="px-4 py-2 rounded-lg bg-slate-200 text-slate-700 hover:bg-slate-300">
                    Batal
                </button>

                <button type="submit"
                        onclick="return confirm('Yakin ingin menghapus jenis kelas ini?')"
                        class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                    Hapus Kelas
                </button>
            </div>

        </form>

    </div>
</div>

<script>
    function openClassModal() {
        const modal = document.getElementById('classModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeClassModal() {
        const modal = document.getElementById('classModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openDeleteClassModal() {
        const modal = document.getElementById('deleteClassModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDeleteClassModal() {
        const modal = document.getElementById('deleteClassModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('classModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeClassModal();
        }
    });

    document.getElementById('deleteClassModal').addEventListener('click', function (event) {
        if (event.target === this) {
            closeDeleteClassModal();
        }
    });

    document.getElementById('deleteClassForm').addEventListener('submit', function () {
        const sesi = document.getElementById('deleteClassSelect').value;

        this.action = "{{ url('/perpus/class-sessions') }}/" + sesi;
    });
</script>

@if(session('success'))
    <div class="bg-emerald-100 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@endsection