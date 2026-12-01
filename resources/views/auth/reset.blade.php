@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<h2 class="text-3xl font-semibold mb-10 text-center">
    Reset Password
</h2>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-6">
        <input type="email" name="email"
            value="{{ $email ?? old('email') }}"
            placeholder="Email"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <div class="mb-6">
        <input type="password" name="password"
            placeholder="New Password"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <div class="mb-10">
        <input type="password" name="password_confirmation"
            placeholder="Confirm Password"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <button type="submit"
        class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
        Reset Password
    </button>
</form>
@endsection