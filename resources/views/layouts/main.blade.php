<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Belajar Laravel')</title>
    
    {{-- CDN Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Inter --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        }
    </style>
</head>

<body class="min-h-screen flex flex-col gradient-bg">

    {{-- Konten utama halaman --}}
    <main class="flex-grow flex items-center justify-center py-12">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-200 py-6">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <p class="text-gray-600">&copy; 2025 Belajar Laravel. All rights reserved.</p>
                <p class="text-gray-500 text-sm mt-2">Dibuat dengan Laravel dan Tailwind CSS</p>
            </div>
        </div>
    </footer>

</body>
</html>
