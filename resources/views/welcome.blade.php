<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Class</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-5 py-3 flex justify-between items-center">
            <h1 class="text-xl font-semibold text-gray-700">LibraryClass</h1>
            <div class="space-x-6">
                <a href="#" class="text-gray-600 hover:text-gray-900">Home</a>
                <a href="#" class="text-gray-600 hover:text-gray-900">About</a>
                <a href="#" class="text-gray-600 hover:text-gray-900">Contact</a>
            </div>
        </div>
    </nav>

    <section class="max-w-6xl mx-auto text-center mt-24 px-6">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">
            Welcome to <span class="text-indigo-600">Library Class</span>
        </h2>
        <p class="text-lg text-gray-600 leading-relaxed">
            A clean, simple, and modern Laravel starter page.  
            Begin building your system with ease and flexibility.
        </p>

        <div class="mt-8">
            <a href="#"
               class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-all">
               Get Started
            </a>
        </div>
    </section>

    <footer class="mt-24 py-6 text-center text-gray-500 text-sm">
        © {{ date('Y') }} Library Class · Built with Laravel
    </footer>
</body>
</html>
