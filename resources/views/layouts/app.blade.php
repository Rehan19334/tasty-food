<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food | @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-white text-gray-900">

    <nav class="flex justify-between items-center px-10 py-8 max-w-7xl mx-auto">
        <div class="text-2xl font-extrabold tracking-tighter italic">TASTY FOOD</div>
        <div class="hidden md:flex space-x-10 text-xs font-bold uppercase tracking-[0.2em] text-gray-400">
            {{-- Navigasi dengan Active State --}}
            <a href="{{ route('home') }}" class="{{ Request::is('/') ? 'text-black border-b-2 border-black' : '' }} pb-1">Home</a>
            <a href="{{ route('tentang') }}" class="{{ Request::is('tentang') ? 'text-black border-b-2 border-black' : '' }} pb-1">Tentang</a>
            <a href="{{ route('berita') }}" class="{{ Request::is('berita') ? 'text-black border-b-2 border-black' : '' }} pb-1">Berita</a>
            <a href="{{ route('galeri') }}" class="{{ Request::is('galeri') ? 'text-black border-b-2 border-black' : '' }} pb-1">Galeri</a>
            <a href="{{ route('kontak') }}" class="{{ Request::is('kontak') ? 'text-black border-b-2 border-black' : '' }} pb-1">Kontak</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#111111] text-white py-20 px-10">
        {{-- Isi Footer Sesuai Kode Kamu --}}
        <div class="max-w-7xl mx-auto text-center">
            <h4 class="text-2xl font-black uppercase mb-4 italic tracking-tighter">Tasty Food</h4>
            <p class="text-gray-500 text-[10px] uppercase tracking-widest">Copyright ©2026 Tasty Food Indonesia</p>
        </div>
    </footer>

</body>
</html>