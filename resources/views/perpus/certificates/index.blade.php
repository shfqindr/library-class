@extends('layouts.admin')

@section('title', 'Sertifikat')
@section('page-title', 'Manajemen Sertifikat')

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
       class="block px-4 py-2 hover:bg-emerald-50 rounded-lg">
        Aduan Mahasiswa
    </a>

    <a href="{{ route('perpus.certificates.index') }}"
       class="block px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg font-medium">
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
@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>

<script src="{{ asset('js/certificate-editor.js') }}"></script>

@endpush

@section('content')
<div class="space-y-6">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 border border-emerald-200 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 border border-red-200 px-4 py-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

  
    {{-- FORM SETTING --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <h2 class="text-lg font-semibold text-slate-700 mb-4">
            Pengaturan Sertifikat
        </h2>

        <form method="POST"
              id="certificateSettingsForm"
              action="{{ route('perpus.certificates.settings') }}"
              enctype="multipart/form-data">

            @csrf

            <div class="grid md:grid-cols-2 gap-4 mb-6">

                <div>
                    <label class="text-sm text-slate-600">
                        Kode Sertifikat
                    </label>

                    <input type="text"
                           name="certificate_code"
                           value="{{ old('certificate_code', $setting->certificate_code ?? 'UN63/LIBCLASS') }}"
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="text-sm text-slate-600">
                        Deadline Download
                    </label>

                    <input type="datetime-local"
                           name="download_deadline"
                           value="{{ isset($setting->download_deadline) && $setting->download_deadline ? \Carbon\Carbon::parse($setting->download_deadline)->format('Y-m-d\TH:i') : '' }}"
                           class="w-full border rounded-lg px-3 py-2 mt-1">
                </div>

            </div>

            {{-- TEMPLATE SERTIFIKAT --}}
            <div class="mb-6 border-t pt-5">

                <h3 class="text-md font-semibold text-slate-700 mb-3">
                    Template Sertifikat
                </h3>

                {{-- ADD TEMPLATE (form terpisah, lihat #addTemplateForm di bawah) --}}
                <div class="flex gap-2 mb-5">

                    <input type="file"
                           name="template"
                           form="addTemplateForm"
                           required
                           accept=".jpg,.jpeg,.png"
                           class="flex-1 border rounded-lg px-3 py-2 bg-white text-sm">

                    <button type="submit"
                            form="addTemplateForm"
                            class="bg-[#436a32] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#365529]">
                        Add Template
                    </button>
                </div>

                {{-- ACTIVE TEMPLATE --}}
                @if($setting && $setting->template_path)
                    <div class="mb-4 text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 px-4 py-3 rounded-lg">
                        Template aktif: {{ basename($setting->template_path) }}
                    </div>
                @endif

                {{-- LIST TEMPLATE --}}
                <div class="grid md:grid-cols-3 gap-4">

                    @forelse($templates as $index => $template)

                        <div class="border rounded-xl p-3 bg-slate-50
                            {{ $setting && $setting->template_path === $template ? 'ring-2 ring-emerald-500' : '' }}">

                            {{-- PREVIEW --}}
                            <div class="w-full h-36 bg-white rounded-lg border mb-3 overflow-hidden flex items-center justify-center">
                                <img
                                    src="{{ route('perpus.certificates.template.preview', ['path' => $template]) }}"
                                    class="w-full h-full object-cover"
                                    alt="Preview Template"
                                    onerror="this.style.display='none'; this.parentElement.innerHTML='<span class=&quot;text-xs text-red-500&quot;>Preview gagal dimuat</span>';">
                            </div>

                            {{-- FILE NAME --}}
                            <p class="text-xs text-slate-600 font-medium break-all mb-1">
                                {{ basename($template) }}
                            </p>

                            <p class="text-[11px] text-slate-400 break-all mb-3">
                                {{ $template }}
                            </p>

                            {{-- STATUS --}}
                            @if($setting && $setting->template_path === $template)
                                <div class="mb-3">
                                    <span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">
                                        Sedang digunakan
                                    </span>
                                </div>
                            @endif

                            {{-- ACTION (form terpisah per template, lihat bawah) --}}
                            <div class="flex gap-2">

                                @if(!($setting && $setting->template_path === $template))
                                    <button type="submit"
                                            form="useTemplateForm-{{ $index }}"
                                            onclick="return confirm('Gunakan template ini sebagai template sertifikat aktif?')"
                                            class="bg-emerald-600 text-white px-3 py-1 rounded text-xs hover:bg-emerald-700">
                                        Use
                                    </button>
                                @endif

                                <button type="submit"
                                        form="deleteTemplateForm-{{ $index }}"
                                        onclick="return confirm('Yakin ingin menghapus template ini?')"
                                        class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700"
                                        {{ $setting && $setting->template_path === $template ? 'disabled' : '' }}>
                                    Delete
                                </button>

                            </div>

                        </div>

                    @empty

                        <div class="text-sm text-slate-500">
                            Belum ada template sertifikat.
                        </div>

                    @endforelse

                </div>

            </div>

            {{-- ================= LAYOUT SERTIFIKAT ================= --}}
            <hr class="my-6">

            <h3 class="text-md font-semibold text-slate-700 mb-4">
                Layout Sertifikat
            </h3>

            <div class="grid md:grid-cols-3 gap-6">

                {{-- Nomor Sertifikat --}}
                <div class="border rounded-lg p-4 bg-slate-50">
                    <h4 class="font-semibold text-slate-700 mb-3">
                        Nomor Sertifikat
                    </h4>

                    <label class="text-sm">Top (cm)</label>
                    <input type="number"
                           step="0.1"
                           id="number_top"
                           name="number_top"
                           value="{{ old('number_top', $setting->number_top ?? 1.5) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Right (cm)</label>
                    <input type="number"
                           step="0.1"
                           id="number_right"
                           name="number_right"
                           value="{{ old('number_right', $setting->number_right ?? 2) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Font Size</label>
                    <input type="number"
                           id="number_font_size"
                           name="number_font_size"
                           value="{{ old('number_font_size', $setting->number_font_size ?? 12) }}"
                           class="w-full border rounded px-3 py-2">
                </div>

                {{-- Nama --}}
                <div class="border rounded-lg p-4 bg-slate-50">
                    <h4 class="font-semibold text-slate-700 mb-3">
                        Nama Mahasiswa
                    </h4>

                    <label class="text-sm">Top (cm)</label>
                    <input type="number"
                           step="0.1"
                           id="name_top"
                           name="name_top"
                           value="{{ old('name_top', $setting->name_top ?? 10.5) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Left (cm)</label>
                    <input type="number"
                           step="0.1"
                           id="name_left"
                           name="name_left"
                           value="{{ old('name_left', $setting->name_left ?? 14.85) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Font Size</label>
                    <input type="number"
                           id="name_font_size"
                           name="name_font_size"
                           value="{{ old('name_font_size', $setting->name_font_size ?? 34) }}"
                           class="w-full border rounded px-3 py-2">
                </div>

                {{-- Deskripsi --}}
                <div class="border rounded-lg p-4 bg-slate-50">
                    <h4 class="font-semibold text-slate-700 mb-3">
                        Deskripsi
                    </h4>

                    <label class="text-sm">Top (cm)</label>
                    <input type="number"
                           step="0.1"
                           id="description_top"
                           name="description_top"
                           value="{{ old('description_top', $setting->description_top ?? 12.5) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Left (cm)</label>
                    <input type="number"
                           step="0.1"
                           id="description_left"
                           name="description_left"
                           value="{{ old('description_left', $setting->description_left ?? 14.85) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Width (%)</label>
                    <input type="number"
                           id="description_width"
                           name="description_width"
                           value="{{ old('description_width', $setting->description_width ?? 80) }}"
                           class="w-full border rounded px-3 py-2 mb-2">

                    <label class="text-sm">Font Size</label>
                    <input type="number"
                           id="description_font_size"
                           name="description_font_size"
                           value="{{ old('description_font_size', $setting->description_font_size ?? 14) }}"
                           class="w-full border rounded px-3 py-2">
                </div>

            </div>

            <div class="mb-6 mt-6">
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox"
                           name="unlimited_download"
                           value="1"
                           {{ ($setting->unlimited_download ?? false) ? 'checked' : '' }}>

                    Unlimited Download
                </label>
            </div>

        </form>

    </div>

    {{-- ============ FORM-FORM TERPISAH (BUKAN NESTED) ============ --}}

    <form id="resetCertificateNumbersForm"
          action="{{ route('perpus.certificates.resetNumbers') }}"
          method="POST"
          class="hidden">
        @csrf
    </form>

    <form id="addTemplateForm"
          method="POST"
          action="{{ route('perpus.certificates.templates.upload') }}"
          enctype="multipart/form-data"
          class="hidden">
        @csrf
    </form>

    @foreach($templates as $index => $template)

        <form id="useTemplateForm-{{ $index }}"
              method="POST"
              action="{{ route('perpus.certificates.templates.use') }}"
              class="hidden">
            @csrf
            <input type="hidden" name="template_path" value="{{ $template }}">
        </form>

        <form id="deleteTemplateForm-{{ $index }}"
              method="POST"
              action="{{ route('perpus.certificates.templates.delete') }}"
              class="hidden">
            @csrf
            @method('DELETE')
            <input type="hidden" name="template_path" value="{{ $template }}">
        </form>

    @endforeach

    {{-- DAFTAR MAHASISWA --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-4">

            <h2 class="text-lg font-semibold text-slate-700">
                Daftar Sertifikat Mahasiswa
            </h2>

            <form method="GET" action="{{ route('perpus.certificates.index') }}" class="flex gap-2">
                <input type="text"
                       name="keyword"
                       value="{{ request('keyword') }}"
                       placeholder="Cari nama / npm"
                       class="border rounded-lg px-4 py-2 text-sm w-64">

                <button type="submit"
                        class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">
                    Cari
                </button>
            </form>

        </div>

        {{-- input tersembunyi untuk menyimpan id elemen yang sedang dipilih --}}
        <input type="hidden" id="selected-element">

        <div
    id="certificate-editor"
    class="relative bg-white shadow-lg overflow-hidden mx-auto"
    style="
        width:100%;
        max-width:1000px;
        aspect-ratio:297/210;
    ">


    <img
        id="editor-background"
        src="{{ $setting && $setting->template_path
            ? route('perpus.certificates.template.preview',
            ['path'=>$setting->template_path])
            : asset('images/certificates.png') }}"
        class="absolute inset-0 w-full h-full object-cover"
    >

    <div
        id="editor-number"
        class="draggable absolute cursor-move">
        No. Sertifikat
    </div>


   <div
    id="editor-name"
    class="draggable absolute cursor-move font-bold uppercase text-center"
    style="
        transform: translateX(-50%);
    ">
    NAMA MAHASISWA
</div>


    <div
        id="editor-description"
        class="draggable absolute cursor-move text-center">
        Telah mengikuti
    </div>


</div>

   {{-- PANEL CONTROL --}}
    <div class="col-span-3">


        <div class="border rounded-xl p-4">


            <h4>
                Properties
            </h4>


            <label class="text-sm">
                Font Size
            </label>

            <input
                id="selected-font"
                type="number"
                class="border w-full">


            <button
                type="button"
                id="reset-layout"
                class="w-full bg-red-600 text-white rounded-lg py-2 mt-4">

                Reset Posisi

            </button>

            <button type="submit"
                    form="certificateSettingsForm"
                    class="w-full bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700 mt-2">
                Simpan Pengaturan
            </button>

            <button type="submit"
                    form="resetCertificateNumbersForm"
                    onclick="return confirm('Yakin ingin mereset SEMUA nomor sertifikat? Semua certificate_number di tabel scores akan dikosongkan.')"
                    class="w-full bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700 mt-2">
                Reset Nomor Sertifikat
            </button>


        </div>
        </div>
        
        <div class="overflow-x-auto">

            <table class="min-w-full text-sm">

                <thead class="bg-slate-50 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">NPM</th>
                        <th class="px-4 py-3 text-left">Nomor Sertifikat</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Download Pertama</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">

                    @forelse($students as $student)

                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $student->name }}
                            </td>

                            <td class="px-4 py-3 font-mono text-slate-600">
                                {{ $student->npm }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                @if($student->score && $student->score->certificate_number)
                                    {{ $student->score->certificate_number }}
                                @else
                                    <span class="text-slate-400">Belum diterbitkan</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($student->score && $student->score->certificate_number)
                                    <span class="px-3 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">
                                        Terbit
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center text-slate-600">
                                @if($student->score && $student->score->downloaded_at)
                                    {{ $student->score->downloaded_at->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('perpus.certificates.download', $student->npm) }}"
                                   class="bg-blue-600 text-white px-3 py-1 rounded-lg text-xs hover:bg-blue-700">
                                    Download
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">
                                Data mahasiswa tidak ditemukan
                            </td>
                        </tr>

                    @endforelse


                </tbody>

            </table>
          

        </div>

        <div class="mt-4">
            {{ $students->links() }}
        </div>

    </div>

</div>
@endsection
