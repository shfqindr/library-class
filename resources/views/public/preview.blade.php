@extends('layouts.guest')

@section('title', 'Preview Sertifikat')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  .hero-bg{
    background:linear-gradient(135deg,#f8faf5 0%,#eef4e8 100%);
}

.glass-card{
    background:rgba(255,255,255,.72);
    backdrop-filter:blur(20px);
    border:1px solid rgba(255,255,255,.7);
}

.soft-card{
    background:rgba(255,255,255,.65);
    backdrop-filter:blur(18px);
    border:1px solid rgba(67,106,50,.08);
}
  :root {
    --brand: #436a32;
    --brand-dark: #2e4a22;
    --brand-light: #eef4e8;
    --brand-mid: #c8ddb0;
  }
</style>

<div class="hero-bg min-h-screen relative overflow-hidden py-10">

    <i class="ti ti-certificate absolute -top-24 -right-24 text-[320px] text-emerald-800/5"></i>
    <i class="ti ti-book absolute -bottom-16 -left-16 text-[180px] text-emerald-800/5 rotate-12"></i>
<div class="text-center mb-10">

    <div class="inline-flex items-center justify-center
                w-20 h-20 rounded-full
                bg-white shadow-md mb-5">

        <i class="ti ti-certificate text-5xl text-emerald-700"></i>

    </div>

    <h1 class="text-4xl font-bold text-slate-800">
        Preview Sertifikat
    </h1>

    <p class="mt-3 text-slate-600">
        Pastikan data sudah benar sebelum mengunduh sertifikat.
    </p>

</div>
    <div class="relative z-10 max-w-7xl mx-auto px-5">
  <div class="grid lg:grid-cols-12 gap-8 items-start">

    {{-- Kiri: Sertifikat --}}
<div class="lg:col-span-8">
      {{-- Certificate Box --}}
      <div class="relative overflow-hidden rounded-3xl shadow-3xl p-10 text-center mb-4"
           style="background: linear-gradient(135deg, var(--brand-light) 0%, #fff 100%); border: 1.5px solid var(--brand-mid);">

        {{-- Decorative circles --}}
        <div class="absolute -top-8 -right-8 w-28 h-28 rounded-full opacity-60"
             style="background: color-mix(in srgb, var(--brand) 8%, transparent);"></div>
        <div class="absolute -bottom-6 -left-6 w-20 h-20 rounded-full opacity-50"
             style="background: color-mix(in srgb, var(--brand) 6%, transparent);"></div>

        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full border-2 mb-4"
             style="background: var(--brand-light); border-color: var(--brand-mid);">
          <i class="ti ti-certificate text-xl" style="color: var(--brand);"></i>
        </div>

        
        <h2 class="text-base font-medium text-slate-600 mb-4">
          Sertifikat Library Class 2026
        </h2>

        <div class="w-10 h-0.5 mx-auto mb-4 rounded" style="background: var(--brand-mid);"></div>

        <p class="text-xs text-slate-400 mb-1">Diberikan kepada</p>
        <h3 class="text-2xl font-semibold mb-1.5" style="color: var(--brand);">
          {{ $student->name }}
        </h3>
        <p class="text-sm text-slate-500 mb-0.5">NPM: {{ $student->npm }}</p>
        <p class="text-sm text-slate-500">{{ $student->faculty->name }}</p>

        <div class="mt-6 pt-4 border-t border-slate-200 text-xs text-slate-400">
          @if($student->score->certificate_number)
            Nomor Sertifikat: {{ $student->score->certificate_number }}
          @else
            Nomor sertifikat akan digenerate saat download
          @endif
        </div>
      </div>

      {{-- Downloaded badge --}}
      @if($student->score->is_downloaded)
        <div class="text-center">
          <span class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-full border"
                style="background: var(--brand-light); border-color: var(--brand-mid); color: var(--brand);">
            <i class="ti ti-check text-sm"></i>
            Sudah diunduh pada: {{ $student->score->downloaded_at->format('d F Y') }}
          </span>
        </div>
      @endif
    </div>

    {{-- Kanan: Sidebar --}}
<div class="lg:col-span-4 space-y-5">

      {{-- Countdown --}}
      <div class="soft-card rounded-3xl p-6">

    <p class="uppercase tracking-widest text-xs text-slate-400 mb-5">
        Masa Download
    </p>

    <div class="rounded-3xl shadow-2xl bg-red-50 p-6 text-center">

        <i class="ti ti-clock-hour-4 text-5xl text-red-500 mb-3"></i>

        <div id="countdown"
             class="text-2xl font-bold text-red-600">
        </div>

    </div>

</div>

      {{-- Actions --}}
      <div class="soft-card rounded-3xl shadow-md border border-slate-200 p-5">
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Aksi</p>
        <div class="flex flex-col gap-2.5">

          <form method="POST" action="{{ route('student.download', $student->npm) }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl text-sm font-medium text-white transition active:scale-[.98]"
                    style="background: var(--brand);"
                    onmouseover="this.style.background='var(--brand-dark)'"
                    onmouseout="this.style.background='var(--brand)'">
              <i class="ti ti-download text-base"></i>
              Download Sertifikat PDF
            </button>
          </form>

          <button type="button"
                  onclick="openComplaint()"
                  class="w-full flex items-center justify-center gap-2 py-4 rounded-3xl shadow-2xl text-sm font-semibold text-slate-600 bg-slate-100 border border-slate-200 hover:bg-slate-200 transition">
            <i class="ti ti-message-report text-base"></i>
            Ajukan Aduan
          </button>

        </div>

        <div class="mt-4 text-center">
          <a href="{{ route('home') }}"
class="flex items-center justify-center gap-2
rounded-3xl shadow-2xl
py-3
font-medium
text-slate-600
hover:bg-slate-100
transition">

<i class="ti ti-arrow-left"></i>

Kembali

</a>
        </div>
      </div>

    </div>
  </div>
</div>


{{-- Modal Aduan --}}
<div id="complaintModal"
     class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50 px-4">
  <div class="soft-card rounded-3xl shadow-md p-6 w-full max-w-md border border-slate-200">

    <h3 class="text-base font-medium text-slate-700 mb-4 flex items-center gap-2">
      <i class="ti ti-message-report" style="color: var(--brand);"></i>
      Ajukan Aduan
    </h3>

    <form method="POST" action="{{ route('student.complaint') }}" class="space-y-4">
      @csrf
      <input type="hidden" name="npm" value="{{ $student->npm }}">

      <textarea name="message"
                rows="4"
                class="w-full border border-slate-200 rounded-xl p-3 text-sm bg-slate-50 focus:outline-none focus:bg-white transition placeholder-slate-400"
                style="focus:border-color: var(--brand);"
                placeholder="Jelaskan masalah Anda (minimal 10 karakter)"
                required>{{ old('message') }}</textarea>

      @error('message')
        <p class="text-xs text-red-500">{{ $message }}</p>
      @enderror
      @error('npm')
        <p class="text-xs text-red-500">{{ $message }}</p>
      @enderror

      <div class="flex gap-2.5">
        <button type="submit"
                class="flex-1 py-2.5 rounded-xl text-sm font-medium text-white transition"
                style="background: var(--brand);"
                onmouseover="this.style.background='var(--brand-dark)'"
                onmouseout="this.style.background='var(--brand)'">
          Kirim
        </button>
        <button type="button"
                onclick="closeComplaint()"
                class="flex-1 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
          Batal
        </button>
      </div>
    </form>
  </div>
</div>


{{-- Countdown Script --}}
<script>
const expiredAt = new Date("{{ $expiredAt->toIso8601String() }}").getTime();
const countdownEl = document.getElementById('countdown');

function updateCountdown() {
    const now = new Date().getTime();
    const distance = expiredAt - now;
    if (distance <= 0) {
        countdownEl.textContent = "Waktu download telah habis";
        return;
    }
    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((distance / (1000 * 60)) % 60);
    countdownEl.textContent = `${days} hari ${hours} jam ${minutes} menit`;
}

updateCountdown();
setInterval(updateCountdown, 1000);
</script>

{{-- Modal Scripts --}}
<script>
function openComplaint() {
    document.getElementById('complaintModal').classList.remove('hidden');
}
function closeComplaint() {
    document.getElementById('complaintModal').classList.add('hidden');
}
</script>

{{-- SweetAlert Notifications --}}
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({ icon: 'success', title: 'Aduan Berhasil Dikirim', text: @json(session('success')), confirmButtonText: 'OK' });
});
</script>
@endif

@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')), confirmButtonText: 'OK' });
});
</script>
@endif

@if($errors->any())
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({ icon: 'error', title: 'Validasi Gagal', text: 'Pastikan isi aduan minimal 10 karakter.', confirmButtonText: 'OK' });
});
</script>
@endif

</div>
@endsection