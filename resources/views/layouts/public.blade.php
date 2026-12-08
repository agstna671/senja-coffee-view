<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $profile->name ?? 'Senja Coffee View')</title>

    <!-- Favicon & Preview Link -->
    <link rel="icon" type="image/jpeg" href="{{ asset('storage/galleries/logo-senja.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/galleries/logo-senja.jpg') }}">
    <meta property="og:title" content="@yield('title', $profile->name ?? 'Senja Coffee View')">
    <meta property="og:description" content="{{ $profile->tagline ?? 'Ngopi santai sambil menikmati city light dari lereng Muria.' }}">
    <meta property="og:image" content="{{ asset('storage/galleries/logo-senja.jpg') }}">
    <meta property="og:type" content="website">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F5F2EB] text-[#1C2420] antialiased flex flex-col min-h-screen">

    <!-- Navbar Pengunjung -->
    <header class="sticky top-0 z-50 bg-[#182620] border-b border-[#25372F] text-stone-100">
        <div class="w-full px-6 md:px-14 h-[66px] flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('storage/galleries/logo-senja.jpg') }}"
                     alt="Logo {{ $profile->name ?? 'Senja Coffee View' }}"
                     class="w-9 h-9 rounded-full object-cover shrink-0">
                <span class="text-xl font-bold tracking-tight text-white">
                    {{ $profile->name ?? 'Senja Coffee View' }}
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-10 text-base font-medium">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'text-[#E8955A] font-semibold' : 'text-stone-200 hover:text-white' }} transition">
                    Beranda
                </a>
                <a href="{{ route('menu') }}"
                   class="{{ request()->routeIs('menu') ? 'text-[#E8955A] font-semibold' : 'text-stone-200 hover:text-white' }} transition">
                    Menu
                </a>
                <a href="{{ route('gallery') }}"
                   class="{{ request()->routeIs('gallery') ? 'text-[#E8955A] font-semibold' : 'text-stone-200 hover:text-white' }} transition">
                    Galeri
                </a>
                <a href="{{ route('about') }}"
                   class="{{ request()->routeIs('about') ? 'text-[#E8955A] font-semibold' : 'text-stone-200 hover:text-white' }} transition">
                    Tentang &amp; Lokasi
                </a>
            </nav>
        </div>

        <!-- Navigasi Mobile -->
        <nav class="md:hidden border-t border-[#25372F] px-6 py-3 flex justify-around text-xs font-medium text-stone-200 bg-[#182620]">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-[#E8955A] font-semibold' : '' }}">Beranda</a>
            <a href="{{ route('menu') }}" class="{{ request()->routeIs('menu') ? 'text-[#E8955A] font-semibold' : '' }}">Menu</a>
            <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'text-[#E8955A] font-semibold' : '' }}">Galeri</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-[#E8955A] font-semibold' : '' }}">Tentang &amp; Lokasi</a>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#182620] text-stone-300 border-t border-[#25372F]">
        <div class="w-full px-6 md:px-12 py-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-sm">
            <p class="text-stone-300">
                {{ $profile->address ?? 'Desa Colo, Kecamatan Dawe, Kabupaten Kudus' }}
            </p>

            @if ($profile && $profile->open_time && $profile->close_time)
                <p class="text-sm font-medium text-[#E8955A]">
                    Buka Setiap Hari: {{ \Carbon\Carbon::parse($profile->open_time)->format('H.i') }} &ndash; {{ \Carbon\Carbon::parse($profile->close_time)->format('H.i') }} WIB
                </p>
            @endif
        </div>

        <div class="border-t border-[#23342C] py-4 text-center text-xs text-stone-400">
            &copy; {{ date('Y') }} {{ $profile->name ?? 'Senja Coffee View' }}
        </div>
    </footer>

</body>
</html>