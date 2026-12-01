@extends('layouts.admin')

@section('title', 'Validasi Data Mahasiswa')
@section('page-title', 'Validasi Data Mahasiswa')

@section('sidebar')
    <a href="{{ route('perpus.dashboard') }}" class="block px-4 py-2 hover:bg-blue-700">📊 Dashboard</a>
    <a href="{{ route('perpus.students.validation') }}" class="block px-4 py-2 bg-blue-900">✅ Validasi Mahasiswa</a>
    <a href="{{ route('perpus.students.index') }}" class="block px-4 py-2 hover:bg-blue-700">👥 Data Mahasiswa</a>
    <a href="{{ route('perpus.students.import.form') }}" class="block px-4 py-2 hover:bg-blue-700">📤 Upload Pendaftar</a>
@endsection

@section('content')

{{-- ================= FILTER ================= --}}
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <form method="GET" action="{{ route('perpus.students.validation') }}"
          class="grid grid-cols-1 md:grid-cols-4 gap-4">

        {{-- Fakultas --}}
        <select name="faculty_id" class="px-4 py-2 border rounded-lg">
            <option value="">Semua Fakultas</option>
            @foreach($faculties as $faculty)
                <option value="{{ $faculty->id }}" {{ request('faculty_id') == $faculty->id ? 'selected' : '' }}>
                    {{ $faculty->name }}
                </option>
            @endforeach
        </select>

        {{-- Sesi --}}
        <select name="session_id" class="px-4 py-2 border rounded-lg">
            <option value="">Semua Sesi</option>
            @foreach($sessions as $session)
                <option value="{{ $session->id }}" {{ request('session_id') == $session->id ? 'selected' : '' }}>
                    {{ $session->name }}
                </option>
            @endforeach
        </select>

        {{-- Status --}}
        <select name="status" class="px-4 py-2 border rounded-lg">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Belum Validasi</option>
            <option value="validated" {{ request('status') == 'validated' ? 'selected' : '' }}>Sudah Validasi</option>
        </select>

        <button type="submit"
                class="bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Filter
        </button>
    </form>
</div>

{{-- ================= TABLE ================= --}}
<div class="bg-white rounded-lg shadow overflow-x-auto">
<table class="min-w-full divide-y divide-gray-200">

    <thead class="bg-gray-50">
        <tr>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase">NPM</th>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase">Nama</th>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase">Program Studi</th>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase">Sesi</th>

            {{-- Kolom Dinamis --}}
            @if(request('session_name') === 'how_to_publish_journal')
                <th class="px-4 py-3 text-xs text-gray-500 uppercase">File Tugas</th>
                <th class="px-4 py-3 text-xs text-gray-500 uppercase">Link Jurnal</th>
            @elseif(request('session_name') === 'journal_search')
                <th class="px-4 py-3 text-xs text-gray-500 uppercase">Artikel</th>
            @endif

            <th class="px-4 py-3 text-xs text-gray-500 uppercase text-center">Absensi</th>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase text-center">ACC</th>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase">Keterangan</th>
            <th class="px-4 py-3 text-xs text-gray-500 uppercase text-center">Aksi</th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200 bg-white">
        @forelse($students as $student)
        <tr>
            <td class="px-4 py-3 font-mono text-sm">{{ $student->npm }}</td>

            <td class="px-4 py-3">
                <div class="font-semibold">{{ $student->name }}</div>
            </td>

            <td class="px-4 py-3 text-sm">
                {{ $student->program_studi }}
                <div class="text-xs text-gray-500">{{ $student->faculty->name }}</div>
            </td>

            <td class="px-4 py-3 text-sm">
                {{ $student->session->name }}
            </td>

            {{-- HOW TO PUBLISH JOURNAL --}}
            @if($student->session->slug === 'how_to_publish_journal')
                <td class="px-4 py-3">
                    @if($student->file_tugas_url)
                        <a href="{{ $student->file_tugas_url }}" target="_blank"
                           class="text-blue-600 text-sm hover:underline">
                            📄 File
                        </a>
                    @else
                        <span class="text-gray-400 text-sm">-</span>
                    @endif
                </td>
                <td class="px-4 py-3">
                    @if($student->link_jurnal)
                        <a href="{{ $student->link_jurnal }}" target="_blank"
                           class="text-blue-600 text-sm hover:underline">
                            🔗 Link
                        </a>
                    @else
                        <span class="text-gray-400 text-sm">-</span>
                    @endif
                </td>
            @endif

            {{-- JOURNAL SEARCH --}}
            @if($student->session->slug === 'journal_search')
                <td class="px-4 py-3 text-sm">
                    {{ $student->artikel ?? '-' }}
                </td>
            @endif

            {{-- Absensi --}}
            <td class="px-4 py-3 text-center">
                <form method="POST" action="{{ route('perpus.students.update-validation', $student->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="checkbox" name="absensi" value="1"
                           onchange="this.form.submit()"
                           {{ $student->absensi ? 'checked' : '' }}>
                </form>
            </td>

            {{-- ACC --}}
            <td class="px-4 py-3 text-center">
                <form method="POST" action="{{ route('perpus.students.update-validation', $student->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="checkbox" name="acc" value="1"
                           onchange="this.form.submit()"
                           {{ $student->acc ? 'checked' : '' }}>
                </form>
            </td>

            {{-- Keterangan --}}
            <td class="px-4 py-3">
                <form method="POST" action="{{ route('perpus.students.update-validation', $student->id) }}">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="keterangan"
                           value="{{ $student->keterangan }}"
                           class="w-full px-2 py-1 border rounded text-sm">
                </form>
            </td>

            {{-- Submit --}}
            <td class="px-4 py-3 text-center">
                @if($student->canBeSubmitted())
                    <form method="POST" action="{{ route('perpus.students.submit', $student->id) }}">
                        @csrf
                        <button class="bg-green-600 text-white px-3 py-1 rounded text-sm">
                            ✅ Submit
                        </button>
                    </form>
                @else
                    <span class="text-gray-400 text-xs">Belum valid</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="10" class="px-5 py-3 text-center text-gray-500">
                Tidak ada data.
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

<div class="mt-4">
    {{ $students->links() }}
</div>
@endsection
