@extends('layouts.guest')

@section('title', 'Cek Library Class')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<!-- SweetAlert Notifications -->
@if(session('status') === 'tidak_terdaftar')
<script>
Swal.fire({ icon: 'error', title: 'Data Tidak Ditemukan', text: 'Data anda tidak terdaftar, silahkan menghadap ke perpus lantai 2', confirmButtonColor: '#436a32' });
</script>
@endif

@if(session('status') === 'belum_selesai')
<script>
Swal.fire({ icon: 'warning', title: 'Belum Menyelesaikan', text: 'Anda belum menyelesaikan tugas, silahkan menghadap ke perpus lantai 2', confirmButtonColor: '#436a32' });
</script>
@endif

@if(session('status') === 'tidak_lulus')
<script>
Swal.fire({ icon: 'warning', title: 'Tidak Lulus', text: 'Anda belum lulus Library Class', confirmButtonColor: '#436a32' });
</script>
@endif

<style>

  .hero-bg{
    display:flex;
    align-items:center;
}

@media (max-width:1024px){

    .hero-bg{
        padding-top:40px;
        padding-bottom:40px;
    }

    .card-glass,
    .soft-card{
        backdrop-filter: blur(14px);
    }
}

@media (max-width:640px){

    h1{
        line-height:1.2;
    }

    .card-glass,
    .soft-card{
        border-radius:24px;
    }
}
  :root {
    --brand: #436a32;
    --brand-dark: #2e4a22;
  }

  .hero-bg {
    background: linear-gradient(135deg, #f8faf5 0%, #eef4e8 100%);
    min-height: 100vh;
  }

 .card-glass {
    background: rgba(255, 255, 255, 0.72);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255,255,255,0.6);
  }

  .soft-card {
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(18px);
    border: 1px solid rgba(67,106,50,0.12);
  }
</style>



<div class="hero-bg min-h-[calc(100vh-96px)] relative overflow-hidden">
  <!-- Hamburger -->
<div class="absolute top-6 right-6 z-50">

    <button id="menuButton"
        class="w-12 h-12 rounded-2xl bg-white/80 backdrop-blur-md border border-white/60 shadow-lg
               flex items-center justify-center
               hover:bg-white transition">

        <i class="ti ti-menu-2 text-2xl text-slate-700"></i>

    </button>

</div>

<div id="menuDropdown"
     class="hidden absolute top-20 right-6 z-50 w-64">

    <div class="rounded-3xl bg-white/90 backdrop-blur-xl
                shadow-2xl border border-white/70 p-3">

        <a href="{{ route('login') }}"
           class="flex items-center gap-3 rounded-2xl
                  px-4 py-3
                  hover:bg-emerald-50 transition">

            <i class="ti ti-lock text-xl text-emerald-700"></i>

            <div>
                <p class="font-semibold text-slate-700">
                    Login Administrator
                </p>

                <p class="text-xs text-slate-500">
                    Dashboard Library Class
                </p>
            </div>

        </a>

    </div>

</div>

    <i class="ti ti-certificate absolute -top-32 -right-32 text-[280px] lg:text-[420px] text-emerald-800/5 pointer-events-none"></i>
  <i class="ti ti-book absolute -bottom-24 -left-20 text-[160px] lg:text-[220px] text-emerald-800/5 pointer-events-none rotate-12"></i>

<div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 py-8">
<div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-center">
        <!-- Left Side - Form -->
      <div class="lg:col-span-5">
<div class="w-full max-w-lg mx-auto lg:max-w-none">  
          <div class="text-center mb-10">
            <div class="flex justify-center mb-6">
    <img src="{{ asset('images/logo.png') }}" 
     alt="Logo Perpustakaan" 
     class="h-28 sm:h-32 lg:h-36 w-auto object-contain">
</div>
            
            <h1 class="text-3xl sm:text-4xl xl:text-5xl font-bold text-slate-800 leading-tight">
              Library Class <span class="text-emerald-700">Certificate</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-slate-600 text-center leading-relaxed">
              Masukkan NPM Anda untuk mengecek status kelulusan dan mengunduh sertifikat
            </p>
          </div>

<div class="card-glass rounded-3xl shadow-xl p-6 sm:p-8">
              <form method="POST" action="{{ route('student.check') }}" class="space-y-8">
              @csrf

              <div>
                <label for="npm" class="block text-sm font-semibold text-slate-600 mb-3">
                  Nomor Pokok Mahasiswa (NPM)
                </label>
                <div class="relative">
                  <i class="ti ti-id-badge-2 absolute left-5 top-1/2 -translate-y-1/2 text-2xl text-slate-400"></i>
                  <input type="text" 
                         id="npm"
                         name="npm"
                         placeholder="Contoh: 22012010355"
                         class="w-full pl-14 pr-5 py-4 text-base sm:text-lg border border-emerald-100 bg-white/70 rounded-2xl focus:border-emerald-600 focus:ring-0 focus:outline-none transition-all"
                         required autofocus>
                </div>
                @error('npm')
                  <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
              </div>

              <button type="submit"
                      class="w-full py-4 rounded-2xl text-white font-semibold text-base sm:text-xl flex items-center justify-center gap-3 hover:brightness-105 active:scale-[0.985] transition-all shadow-lg"
                      style="background: linear-gradient(135deg,#4d8b3b,#315526);">
                      <i class="ti ti-search"></i>
                Cek Status Kelulusan
              </button>
            </form>
          </div>

          <p class="text-center text-slate-400 text-sm mt-6 flex items-center justify-center gap-2">
                   </p>
        </div>
      </div>

     <!-- Right Side -->
<div class="lg:col-span-7 space-y-6">

    <!-- Card Lulus -->
    <div class="soft-card rounded-3xl p-6 shadow-md">
        <div class="flex items-start gap-5">

            <div class="w-14 h-14 flex-shrink-0 rounded-2xl bg-emerald-100 flex items-center justify-center">
                <i class="ti ti-certificate text-3xl text-emerald-700"></i>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-emerald-700">
                    Sudah Lulus
                </h3>

                <p class="mt-2 text-slate-600 leading-relaxed">
                    Anda dapat melihat preview sertifikat dan langsung
                    mengunduh sertifikat resmi dalam format PDF.
                </p>
            </div>

        </div>
    </div>

    <!-- Card Belum Lulus -->
    <div class="soft-card rounded-3xl p-6 shadow-md">
        <div class="flex items-start gap-5">

            <div class="w-14 h-14 flex-shrink-0 rounded-2xl bg-amber-100 flex items-center justify-center">
                <i class="ti ti-alert-triangle text-3xl text-amber-600"></i>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-amber-700">
                    Belum Lulus
                </h3>

                <p class="mt-2 text-slate-600 leading-relaxed">
                    Silakan menyelesaikan seluruh tugas Library Class
                    atau datang ke Perpustakaan Lantai 2 untuk informasi
                    lebih lanjut.
                </p>
            </div>

        </div>
    </div>

    <!-- Panduan -->
    <div class="bg-white rounded-3xl p-7 border border-slate-100 shadow-sm">

        <h3 class="text-lg font-semibold text-slate-800 mb-6">
            Panduan Singkat
        </h3>

        <div class="space-y-5">

            @foreach([
    ['1', 'Masukkan NPM Anda'],
    ['2', 'Klik Cek Status'],
    ['3', 'Unduh Sertifikat']
] as $step)

            <div class="flex items-start gap-4">

                <div
                    class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-semibold flex items-center justify-center flex-shrink-0">
                    {{ $step[0] }}
                </div>

                <div>
                    <p class="font-medium text-slate-700">
    {{ $step[1] }}
</p>

@if(isset($step[2]))
    <p class="text-sm text-slate-500 mt-1">
        {{ $step[2] }}
    </p>
@endif
                </div>

            </div>
           

            @endforeach

        </div>

    </div>

</div>

      </div>
    </div>
  </div>
</div>

<script>
const menuButton = document.getElementById('menuButton');
const menuDropdown = document.getElementById('menuDropdown');

menuButton.addEventListener('click', function () {
    menuDropdown.classList.toggle('hidden');
});

document.addEventListener('click', function (e) {

    if (!menuButton.contains(e.target) &&
        !menuDropdown.contains(e.target)) {

        menuDropdown.classList.add('hidden');

    }

});
</script>
@endsection