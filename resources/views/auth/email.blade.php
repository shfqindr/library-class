@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<h2 class="text-3xl font-semibold mb-10 text-center">
    Forgot Password
</h2>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-10">
        <input type="email" name="email"
            placeholder="Enter your email"
            class="w-full border-b border-gray-400 py-2 focus:outline-none focus:border-blue-500"
            required>
    </div>

    <button type="submit"
        class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
        Send Reset Link
    </button>
</form>
@endsection