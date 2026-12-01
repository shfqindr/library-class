<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @stack('styles')
</head>

<body class="bg-slate-100">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col">

        <!-- LOGO -->
        <div class="h-16 flex items-center justify-center border-b border-slate-200">
            <img src="{{ asset('images/logo.png') }}" class="h-10 object-contain">
        </div>

        <!-- MENU -->
        <nav class="flex-1 px-4 py-5 space-y-1 text-sm text-slate-600">
            @yield('sidebar')
        </nav>

        <!-- LOGOUT -->
        <div class="p-4 border-t border-slate-200">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left text-red-500 hover:text-red-600 font-medium transition">
                    Logout
                </button>
            </form>
        </div>

    </aside>


    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- HEADER -->
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-6">

            <h1 class="text-lg font-semibold text-slate-800">
                @yield('page-title')
            </h1>

            <div class="text-sm text-slate-600">
                @auth
                    <a href="{{ route('profile.edit') }}" 
                       class="hover:text-blue-600 font-medium transition">
                        {{ auth()->user()->name }}
                    </a>
                @endauth
            </div>

        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-y-auto bg-slate-100 px-5 py-4">

            <div class="max-w-6xl">

                <!-- Alerts -->
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-6">
                        <ul class="list-disc ml-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')

            </div>

        </main>

    </div>

</div>

@stack('scripts')

</body>
</html>