@extends('layouts.admin')

@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')

@section('sidebar')

<a href="{{ route('perpus.dashboard') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
    Dashboard
</a>

<a href="{{ route('perpus.students.index') }}"
   class="block px-4 py-2 rounded-lg bg-emerald-100 text-emerald-700 font-medium">
    Data Mahasiswa
</a>

<a href="{{ route('perpus.students.import.form') }}"
   class="block px-4 py-2 rounded-lg hover:bg-emerald-50">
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

<div class="space-y-6">
@if(session('success'))
    <div class="bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg px-4 py-3 text-sm">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-700 border border-red-200 rounded-lg px-4 py-3 text-sm">
        {{ session('error') }}
    </div>
@endif


{{-- FILTER CEPAT --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
    <div class="text-center mb-4">
        <h3 class="text-sm font-semibold text-slate-700">Filter Cepat Kelas</h3>
        <p class="text-xs text-slate-400">Klik salah satu kelas untuk menampilkan data mahasiswa</p>
    </div>

    <div class="flex flex-wrap justify-center gap-2">

        @foreach($classEvents as $event)
            <a href="{{ route('perpus.students.index', ['class_event_id' => $event->id]) }}"
               class="px-4 py-2 rounded-lg text-sm border transition
               {{ request('class_event_id') == $event->id
                    ? 'bg-emerald-600 text-white border-emerald-600'
                    : 'bg-white text-slate-700 border-slate-300 hover:bg-emerald-50' }}">

                {{ $event->classSession->name ?? '-' }}
                -
                {{ \Carbon\Carbon::parse($event->class_date)->format('d/m/Y') }}
                -
                Sesi {{ $event->sesi }}

            </a>
        @endforeach

    </div>
</div>


{{-- FILTER MANUAL --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

    <form method="GET" action="{{ route('perpus.students.index') }}" class="space-y-4">

        <div class="grid md:grid-cols-5 gap-3">

            <select name="class_session_id" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Kelas</option>

                @foreach($classSessions as $session)
                    <option value="{{ $session->sesi }}"
                        {{ request('class_session_id') == $session->sesi ? 'selected' : '' }}>
                        {{ $session->name }}
                    </option>
                @endforeach
            </select>

            <select name="sesi" class="border rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Sesi</option>
                <option value="1" {{ request('sesi') == 1 ? 'selected' : '' }}>Sesi 1</option>
                <option value="2" {{ request('sesi') == 2 ? 'selected' : '' }}>Sesi 2</option>
                <option value="3" {{ request('sesi') == 3 ? 'selected' : '' }}>Sesi 3</option>
            </select>

            <input
                type="date"
                name="class_date"
                value="{{ request('class_date') }}"
                class="border rounded-lg px-3 py-2 text-sm">

            <select name="filter" class="border rounded-lg px-3 py-2 text-sm">
                <option value="name" {{ request('filter') == 'name' ? 'selected' : '' }}>Nama</option>
                <option value="npm" {{ request('filter') == 'npm' ? 'selected' : '' }}>NPM</option>
            </select>

            <input
                type="text"
                name="keyword"
                value="{{ request('keyword') }}"
                placeholder="Cari mahasiswa..."
                class="border rounded-lg px-3 py-2 text-sm">

        </div>

        <div class="flex flex-wrap justify-end gap-2">

            <button
                type="submit"
                class="bg-emerald-600 text-white rounded-lg px-5 py-2 text-sm hover:bg-emerald-700">
                Filter
            </button>

            <button
                type="submit"
                form="deleteClassStudentsForm"
                onclick="return confirm('Yakin ingin menghapus semua data mahasiswa dari kelas/event yang dipilih? Tindakan ini tidak bisa dibatalkan.')"
                class="bg-red-600 text-white rounded-lg px-5 py-2 text-sm hover:bg-red-700">
                Hapus Data Kelas
            </button>

            <button
                type="submit"
                form="deleteClassEventForm"
                onclick="return confirm('Yakin ingin menghapus event kelas beserta semua data mahasiswanya? Tindakan ini tidak bisa dibatalkan.')"
                class="bg-red-800 text-white rounded-lg px-5 py-2 text-sm hover:bg-red-900">
                Hapus Event Kelas
            </button>

        </div>

    </form>

    {{-- FORM HAPUS DATA MAHASISWA SAJA --}}
    <form
        id="deleteClassStudentsForm"
        action="{{ route('perpus.students.deleteClassStudents') }}"
        method="POST"
        class="hidden">
        @csrf

        <input type="hidden" name="class_event_id" value="{{ request('class_event_id') }}">
        <input type="hidden" name="class_session_id" value="{{ request('class_session_id') }}">
        <input type="hidden" name="class_date" value="{{ request('class_date') }}">
        <input type="hidden" name="sesi" value="{{ request('sesi') }}">
    </form>

    {{-- FORM HAPUS EVENT + DATA MAHASISWA --}}
    <form
        id="deleteClassEventForm"
        action="{{ route('perpus.students.deleteClassEvent') }}"
        method="POST"
        class="hidden">
        @csrf

        <input type="hidden" name="class_event_id" value="{{ request('class_event_id') }}">
        <input type="hidden" name="class_session_id" value="{{ request('class_session_id') }}">
        <input type="hidden" name="class_date" value="{{ request('class_date') }}">
        <input type="hidden" name="sesi" value="{{ request('sesi') }}">
    </form>

</div>


{{-- STATE --}}
@if(
    !request('class_event_id') &&
    !request('class_session_id') &&
    !request('class_date') &&
    !request('sesi')
)

<div class="bg-white border border-slate-200 rounded-xl p-6 text-center text-slate-500">
    Silakan pilih minimal <b>kelas</b>, <b>tanggal</b>, atau <b>sesi</b> terlebih dahulu
</div>

@elseif($students && $students->isEmpty())

<div class="bg-white border border-slate-200 rounded-xl p-6 text-center text-slate-500">
    Data tidak ditemukan
</div>

@elseif($students)

{{-- TABLE --}}
<div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">

<form action="{{ route('perpus.students.validation.save') }}" method="POST">
@csrf

<table class="min-w-full text-sm">

<thead class="bg-slate-50 text-slate-600 uppercase text-xs">
<tr>
<th class="px-4 py-3 text-left">Nama</th>
<th class="px-4 py-3 text-left">NPM</th>
<th class="px-4 py-3 text-left">Fakultas</th>
<th class="px-4 py-3 text-center">File Tugas</th>
<th class="px-4 py-3 text-center">Link Jurnal</th>
<th class="px-4 py-3 text-center w-20">Absensi</th>
<th class="px-4 py-3 text-center w-20">ACC</th>
<th class="px-4 py-3 text-center w-32">Status</th>
<th class="px-4 py-3 text-center w-40">Aksi</th>
</tr>
</thead>

<tbody class="divide-y divide-slate-200">

@foreach($students as $student)

<tr class="hover:bg-slate-50 transition">

<td class="px-4 py-3 font-medium text-slate-700">{{ $student->name }}</td>
<td class="px-4 py-3 text-slate-600 font-mono">{{ $student->npm }}</td>
<td class="px-4 py-3 text-slate-600">{{ $student->faculty->name ?? '-' }}</td>

<td class="px-4 py-3 text-center">
@if($student->file_tugas_url)
<a href="{{ $student->file_tugas_url }}" target="_blank" class="text-emerald-600 hover:underline">Lihat File</a>
@else
<span class="text-slate-400">-</span>
@endif
</td>

<td class="px-4 py-3 text-center">
@if($student->link_jurnal)
<a href="{{ $student->link_jurnal }}" target="_blank" class="text-blue-600 hover:underline">Buka Link</a>
@else
<span class="text-slate-400">-</span>
@endif
</td>

<td class="px-4 py-3 text-center">
<input type="checkbox" name="students[{{ $student->id }}][absensi]" value="1" class="mx-auto h-4 w-4" {{ $student->absensi ? 'checked':'' }}>
</td>

<td class="px-4 py-3 text-center">
<input type="checkbox" name="students[{{ $student->id }}][acc]" value="1" class="mx-auto h-4 w-4" {{ $student->acc ? 'checked':'' }}>
</td>

<td class="px-4 py-3 text-center">
@if($student->needs_revision)
<span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-600">Perlu Revisi</span>
@elseif($student->absensi && $student->acc)
<span class="px-3 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">Lulus</span>
@else
<span class="px-3 py-1 text-xs rounded-full bg-slate-100 text-slate-500">Draft</span>
@endif
</td>

<td class="px-4 py-3 text-center">
<div class="flex justify-center gap-2">
<button type="submit" class="bg-emerald-600 text-white px-3 py-1 rounded text-xs hover:bg-emerald-700">Simpan</button>
<button type="button" onclick="openRevisionModal('{{ $student->npm }}')" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600">Revisi</button>
</div>
</td>

</tr>

@endforeach

</tbody>
</table>

</form>
</div>

{{-- PAGINATION --}}
@if($students instanceof \Illuminate\Pagination\LengthAwarePaginator)
<div class="mt-4">
{{ $students->links() }}
</div>
@endif

@endif

</div>

{{-- ================= POPUP EMAIL REVISION ================= --}}

<script>
function openRevisionModal(npm)
{
    document.getElementById("revisionModal").classList.remove("hidden");
    document.getElementById("revisionModal").classList.add("flex");

    document.getElementById("revisionNpm").value = npm;
    document.getElementById("revisionEmail").value = "";
}

function closeRevisionModal()
{
    document.getElementById("revisionModal").classList.add("hidden");
    document.getElementById("revisionModal").classList.remove("flex");
}

document.getElementById("revisionForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    const npm = document.getElementById("revisionNpm").value;

    const formData = new FormData();
    formData.append("email", document.getElementById("revisionEmail").value);
    formData.append("message", document.getElementById("revisionMessage").value);

    const file = document.getElementById("revisionAttachment").files[0];
    if (file) {
        formData.append("attachment", file);
    }

    try {
        const response = await fetch("{{ url('/perpus/students') }}/" + npm + "/send-revision", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Accept": "application/json"
            },
            body: formData
        });

        const text = await response.text();

        let result;
        try {
            result = JSON.parse(text);
        } catch (e) {
            console.error(text);
            throw new Error("Server tidak mengembalikan JSON. Cek console atau laravel.log.");
        }

        if (!response.ok) {
            throw new Error(result.message || "Gagal mengirim email.");
        }

        alert(result.message || "Email revisi berhasil dikirim.");
        document.getElementById("revisionForm").reset();
        closeRevisionModal();

    } catch (error) {
        console.error(error);
        alert("Gagal mengirim email:\n" + error.message);
    }
});
</script>

@endsection

<div id="revisionModal"
class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

<div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">

<h2 class="text-lg font-semibold mb-4">
Kirim Email Revisi
</h2>

<form id="revisionForm" enctype="multipart/form-data">
<input type="hidden" id="revisionNpm">

<label class="text-sm text-slate-600">Email Mahasiswa</label>

<input
type="email"
id="revisionEmail"
class="w-full border rounded-lg px-3 py-2 mt-1 mb-4"
required>

<label class="text-sm text-slate-600">Pesan Revisi</label>

<textarea
id="revisionMessage"
class="w-full border rounded-lg px-3 py-2 mt-1 mb-4"
rows="4"
placeholder="Tuliskan revisi yang harus diperbaiki"></textarea>

<div class="flex justify-end gap-2">
<label class="text-sm text-slate-600">
    Lampiran JPG (opsional)
</label>

<input
    type="file"
    id="revisionAttachment"
    name="attachment"
    accept=".jpg,.jpeg,.png"
    class="w-full border rounded-lg px-3 py-2 mt-1 mb-4 bg-white">
<button
type="button"
onclick="closeRevisionModal()"
class="px-4 py-2 rounded bg-gray-200">
Batal
</button>

<button
type="submit"
class="px-4 py-2 rounded bg-emerald-600 text-white">
Kirim Email
</button>

</div>

</form>

</div>

</div>