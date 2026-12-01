<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex">

    <!-- LEFT SIDE -->
    <div class="hidden md:flex w-1/2 bg-[#E5E5E5] items-center justify-center">
        <img src="{{ asset('images/logo.png') }}" 
             class="w-80 object-contain">
    </div>

    <!-- RIGHT SIDE -->
    <div class="w-full md:w-1/2 flex items-center justify-center bg-white rounded-l-[60px]">
        <div class="w-[400px] px-8 py-12">
            @yield('content')
        </div>
    </div>

</body>
</html>