<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="h-screen flex overflow-hidden bg-[#E5E5E5]">

    <!-- LEFT SIDE -->
    <div class="hidden md:flex w-1/2 items-center justify-center">
        <img src="{{ asset('images/logo.png') }}" 
             class="w-80 object-contain">
    </div>

    <!-- RIGHT SIDE -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-white md:rounded-l-[60px]">
        <div class="w-full max-w-[400px] px-8 py-12">
            @yield('content')
        </div>
    </div>

</body>
</html>