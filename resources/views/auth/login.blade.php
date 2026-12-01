@extends('layouts.auth')

@section('title', 'Sign-in')

@section('content')

@if(session('success'))
    <div class="mb-4 border border-emerald-200 bg-emerald-50 text-emerald-700 px-4 py-3 rounded-xl">
        {{ session('success') }}
    </div>
@endif

<h2 class="text-3xl font-semibold mb-10 text-center">
    Sign-in
</h2>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="mb-8">
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="Email"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <div class="mb-10">
        <input type="password" name="password"
            placeholder="Password"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <button type="submit"
        class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
        Login
    </button>
<p class="text-sm text-center mt-6">
    Belum punya akun?
    <a href="{{ route('register') }}" class="text-blue-500 hover:underline">
        Register
    </a>
</p>

<a href="{{ route('home') }}"
   class="block w-full text-center mt-4 text-white py-2 rounded-lg transition"
   style="background-color: #436a32;"
   onmouseover="this.style.backgroundColor='#365529'"
   onmouseout="this.style.backgroundColor='#436a32'">
    Kembali ke Halaman Cek Nilai
</a>
   
</form>
@endsection