@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')

<h2 class="text-3xl font-semibold mb-10 text-center">
    Create Account
</h2>

<form method="POST" action="{{ route('register.store') }}">
    @csrf

    {{-- NAME --}}
    <div class="mb-6">
        <input type="text" name="name"
            value="{{ old('name') }}"
            placeholder="Nama"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    {{-- EMAIL --}}
    <div class="mb-6">
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="Email"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    {{-- PASSWORD --}}
    <div class="mb-6">
        <input type="password" name="password"
            placeholder="Password"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    {{-- CONFIRM PASSWORD --}}
    <div class="mb-8">
        <input type="password" name="password_confirmation"
            placeholder="Confirm Password"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <button type="submit"
        class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
        Register
    </button>

</form>

<p class="text-sm text-center mt-6">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="text-blue-500">
        Login
    </a>
</p>

@endsection