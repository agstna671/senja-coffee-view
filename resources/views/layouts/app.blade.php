<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin &mdash; {{ config('app.name', 'Senja Coffee View') }}</title>

    <!-- Favicon & Preview Link -->
    <link rel="icon" type="image/jpeg" href="{{ asset('storage/galleries/logo-senja.jpg') }}">
    <link rel="apple-touch-icon" href="{{ asset('storage/galleries/logo-senja.jpg') }}">
    <meta property="og:title" content="Admin &mdash; {{ config('app.name', 'Senja Coffee View') }}">
    <meta property="og:image" content="{{ asset('storage/galleries/logo-senja.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F5F2EB] text-[#1C2420] antialiased">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">

        <!-- Overlay Mobile -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-black/50 lg:hidden" style="display: none;"></div>

        <!-- Sidebar Kiri -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-[#182620] text-stone-200 flex flex-col justify-between transition-transform duration-200 lg:static lg:translate-x-0 shrink-0 border-r border-[#25372F]">

            <div>
                <!-- Header Brand -->
                <div class="h-[66px] px-5 flex items-center gap-3 border-b border-[#25372F]">
                    <img src="{{ asset('storage/galleries/logo-senja.jpg') }}"
                         alt="Logo {{ config('app.name', 'Senja Coffee View') }}"
                         class="w-9 h-9 rounded-full object-cover shrink-0">
                    <span class="text-base font-bold tracking-tight text-white truncate">
                        Senja Coffee View
                    </span>
                </div>

                <!-- Navigasi Utama -->
                <nav class="px-4 py-7 space-y-1.5">
                    <p class="px-3.5 text-[11px] font-semibold uppercase tracking-[0.2em] text-stone-400 mb-3">
                        Kelola Konten
                    </p>

                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[15px] transition {{ request()->routeIs('dashboard') ? 'bg-white/10 text-[#E8955A] font-semibold border-l-2 border-[#D97736]' : 'text-stone-300 hover:text-white hover:bg-white/5 font-medium' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[15px] transition {{ request()->routeIs('admin.categories.*') ? 'bg-white/10 text-[#E8955A] font-semibold border-l-2 border-[#D97736]' : 'text-stone-300 hover:text-white hover:bg-white/5 font-medium' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Kategori Menu</span>
                    </a>

                    <a href="{{ route('admin.menus.index') }}"
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[15px] transition {{ request()->routeIs('admin.menus.*') ? 'bg-white/10 text-[#E8955A] font-semibold border-l-2 border-[#D97736]' : 'text-stone-300 hover:text-white hover:bg-white/5 font-medium' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>Daftar Menu</span>
                    </a>

                    <a href="{{ route('admin.galleries.index') }}"
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[15px] transition {{ request()->routeIs('admin.galleries.*') ? 'bg-white/10 text-[#E8955A] font-semibold border-l-2 border-[#D97736]' : 'text-stone-300 hover:text-white hover:bg-white/5 font-medium' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Galeri Suasana</span>
                    </a>

                    <a href="{{ route('admin.cafe.edit') }}"
                       class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-lg text-[15px] transition {{ request()->routeIs('admin.cafe.*') ? 'bg-white/10 text-[#E8955A] font-semibold border-l-2 border-[#D97736]' : 'text-stone-300 hover:text-white hover:bg-white/5 font-medium' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>Profil Kedai</span>
                    </a>
                </nav>
            </div>

            <!-- Bagian Bawah Sidebar -->
            <div class="p-5 border-t border-[#25372F] space-y-3">
                <a href="{{ route('home') }}" target="_blank"
                   class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-lg bg-white/5 hover:bg-white/10 text-xs font-semibold text-stone-200 transition">
                    <span>Lihat Website Pengunjung</span>
                    <svg class="w-3.5 h-3.5 text-[#E8955A]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>

                <div class="flex items-center justify-between pt-2 px-1">
                    <a href="{{ route('profile.edit') }}" class="min-w-0 group">
                        <p class="text-xs font-semibold text-white group-hover:text-[#E8955A] truncate">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-stone-400 truncate">Akun Pengelola</p>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar"
                                class="p-2 rounded-lg text-stone-400 hover:text-red-400 hover:bg-white/5 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-[66px] bg-[#182620] border-b border-[#25372F] text-stone-100 px-6 md:px-10 flex items-center justify-between gap-6 sticky top-0 z-20">
                <div class="flex items-center gap-3 flex-1 min-w-0">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-stone-200 hover:bg-white/10 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    @isset($header)
                        <div class="flex-1 min-w-0 text-white">{{ $header }}</div>
                    @endisset
                </div>

                <div class="text-xs text-stone-300 hidden md:block shrink-0 pl-4 border-l border-[#2D4239]">
                    {{ now()->translatedFormat('d M Y') }}
                </div>
            </header>

            <main class="flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>