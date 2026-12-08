<x-app-layout>
    @php
        $totalMenus     = \App\Models\Menu::count();
        $featuredMenus  = \App\Models\Menu::with('category')->where('is_featured', true)->get();
        $categories     = \App\Models\Category::withCount('menus')->orderBy('name')->get();
        $allGalleries   = \App\Models\Gallery::latest()->get();

        $heroPhoto  = $allGalleries->firstWhere('is_hero', true);
        $aboutPhoto = $allGalleries->firstWhere('is_about', true);
        $profile    = \App\Models\CafeProfile::first();

        $heroFallback  = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');
        $aboutFallback = asset('images/LPoEtN4bgwKNe3aLVEisJN8VpROExytQr9dUtPYE.jpg');
        $pecelImage    = asset('images/pecel-pakis.jpg');
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-lg font-bold tracking-tight text-white">
                Ringkasan Kedai
            </h1>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.menus.create') }}"
                   class="px-4 py-2 rounded-lg bg-[#D97736] hover:bg-[#C26527] text-white text-xs sm:text-sm font-semibold transition">
                    + Menu Baru
                </a>
                <a href="{{ route('admin.galleries.create') }}"
                   class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white text-xs sm:text-sm font-medium transition">
                    + Foto Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-6 md:px-10 py-10 space-y-12">

        <!-- 1. Statistik Ringan -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-8 pb-8 border-b border-[#DCD6CA]">
            <a href="{{ route('admin.menus.index') }}" class="group">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 group-hover:text-[#182620] transition">
                    Total Sajian
                </p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-bold text-[#182620]">{{ $totalMenus }}</span>
                    <span class="text-sm text-stone-500">item</span>
                </div>
            </a>

            <a href="{{ route('admin.menus.index') }}" class="group">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 group-hover:text-[#182620] transition">
                    Menu Andalan
                </p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-bold text-[#D97736]">{{ $featuredMenus->count() }}</span>
                    <span class="text-sm text-stone-500">di beranda</span>
                </div>
            </a>

            <a href="{{ route('admin.categories.index') }}" class="group">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 group-hover:text-[#182620] transition">
                    Kategori
                </p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-bold text-[#182620]">{{ $categories->count() }}</span>
                    <span class="text-sm text-stone-500">kelompok</span>
                </div>
            </a>

            <a href="{{ route('admin.galleries.index') }}" class="group">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 group-hover:text-[#182620] transition">
                    Galeri Foto
                </p>
                <div class="mt-2 flex items-baseline gap-2">
                    <span class="text-3xl sm:text-4xl font-bold text-[#182620]">{{ $allGalleries->count() }}</span>
                    <span class="text-sm text-stone-500">suasana</span>
                </div>
            </a>
        </section>

        <!-- 2. Visual Utama -->
        <section class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Visual Halaman Depan</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-[#182620]">Suasana &amp; Visual Beranda</h2>
                </div>
                <a href="{{ route('admin.galleries.index') }}" class="text-sm font-semibold text-[#182620] hover:text-[#D97736] transition">
                    Kelola Semua Galeri &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Background Utama (7 Kolom) -->
                <figure class="lg:col-span-7 group">
                    <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#E6E1D6] relative">
                        @if ($heroPhoto)
                            <img src="{{ $heroFallback }}"
                                 alt="{{ $heroPhoto->title }}"
                                 class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-sm text-stone-400">
                                Belum ada foto utama dipilih
                            </div>
                        @endif

                        <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-[#111B16]/85 via-[#111B16]/35 to-transparent flex items-end justify-between gap-4">
                            <div>
                                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[#F2A672]">
                                    Background Utama
                                </span>
                                <p class="text-base sm:text-lg font-bold text-white mt-0.5">
                                    {{ $heroPhoto->title ?? 'Belum dipilih' }}
                                </p>
                            </div>

                            <a href="{{ $heroPhoto ? route('admin.galleries.edit', $heroPhoto) : route('admin.galleries.index') }}"
                               class="px-4 py-2 rounded-lg bg-white hover:bg-stone-100 text-[#182620] text-xs font-semibold transition shrink-0">
                                {{ $heroPhoto ? 'Ubah / Potong' : 'Pilih Foto' }}
                            </a>
                        </div>
                    </div>
                </figure>

                <!-- Foto Tentang Kami -->
                <figure class="lg:col-span-5 group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-[#E6E1D6] relative">
                        @if ($aboutPhoto)
                            <img src="{{ asset('storage/' . $aboutPhoto->image) }}"
                                 alt="{{ $aboutPhoto->title }}"
                                 data-fallback="{{ $aboutFallback }}"
                                 onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                 class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-sm text-stone-400">
                                Belum ada foto profil dipilih
                            </div>
                        @endif

                        <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-[#111B16]/85 via-[#111B16]/35 to-transparent flex items-end justify-between gap-4">
                            <div class="min-w-0">
                                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-stone-200">
                                    Foto Tentang Kami
                                </span>
                                <p class="text-base font-bold text-white truncate mt-0.5">
                                    {{ $aboutPhoto->title ?? 'Belum dipilih' }}
                                </p>
                            </div>

                            <a href="{{ $aboutPhoto ? route('admin.galleries.edit', $aboutPhoto) : route('admin.galleries.index') }}"
                               class="px-4 py-2 rounded-lg bg-white hover:bg-stone-100 text-[#182620] text-xs font-semibold transition shrink-0">
                                {{ $aboutPhoto ? 'Ubah / Potong' : 'Pilih Foto' }}
                            </a>
                        </div>
                    </div>
                </figure>
            </div>
        </section>

        <!-- 3. Menu Andalan & Info Kedai -->
        <section class="pt-10 border-t border-[#DCD6CA] grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <!-- Daftar Menu Andalan -->
            <div class="lg:col-span-7 space-y-5">
                <div class="flex items-baseline justify-between border-b border-[#182620]/20 pb-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Pilihan Favorit</p>
                        <h2 class="mt-1 text-xl sm:text-2xl font-bold text-[#182620]">Menu Andalan di Beranda</h2>
                    </div>
                    <a href="{{ route('admin.menus.index') }}" class="text-sm font-semibold text-[#182620] hover:text-[#D97736] transition">
                        Semua Menu &rarr;
                    </a>
                </div>

                @if ($featuredMenus->isEmpty())
                    <p class="py-6 text-sm text-stone-500">
                        Belum ada menu andalan yang dipilih.
                    </p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 divide-y sm:divide-y-0 divide-[#E2DDD2]">
                        @foreach ($featuredMenus as $item)
                            @php
                                $menuFallback = str_contains(strtolower($item->name ?? ''), 'pecel')
                                    ? $pecelImage
                                    : $aboutFallback;
                            @endphp
                            <a href="{{ route('admin.menus.edit', $item) }}"
                               class="group py-3.5 sm:border-b sm:border-[#E2DDD2] flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-xl overflow-hidden bg-[#E6E1D6] shrink-0">
                                    @if ($item->photo)
                                        <img src="{{ asset('storage/' . $item->photo) }}"
                                             alt="{{ $item->name }}"
                                             data-fallback="{{ $menuFallback }}"
                                             onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0">
                                    <p class="text-[15px] font-bold text-[#182620] group-hover:text-[#D97736] transition truncate">
                                        {{ $item->name }}
                                    </p>
                                    <div class="flex items-center justify-between gap-2 mt-0.5">
                                        <span class="text-xs text-stone-500 truncate">{{ $item->category->name }}</span>
                                        <span class="text-sm font-bold text-[#182620] shrink-0">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Profil & Operasional -->
            <div class="lg:col-span-5 lg:pl-8 lg:border-l border-[#DCD6CA] space-y-5">
                <div class="flex items-baseline justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Informasi Publik</p>
                        <h2 class="mt-1 text-xl sm:text-2xl font-bold text-[#182620]">Profil &amp; Operasional</h2>
                    </div>
                    <a href="{{ route('admin.cafe.edit') }}" class="text-sm font-semibold text-[#D97736] hover:underline">
                        Edit Profil
                    </a>
                </div>

                @if ($profile)
                    <dl class="divide-y divide-[#DCD6CA] border-y border-[#DCD6CA] text-[15px]">
                        <div class="py-3.5 flex justify-between gap-4">
                            <dt class="text-stone-500">Jam Buka</dt>
                            <dd class="font-semibold text-[#182620] text-right">
                                Setiap Hari, {{ \Carbon\Carbon::parse($profile->open_time)->format('H.i') }} &ndash; {{ \Carbon\Carbon::parse($profile->close_time)->format('H.i') }} WIB
                            </dd>
                        </div>

                        <div class="py-3.5 flex justify-between gap-4">
                            <dt class="text-stone-500 shrink-0">Lokasi</dt>
                            <dd class="font-semibold text-[#182620] text-right leading-relaxed">
                                {{ $profile->address }}
                            </dd>
                        </div>

                        <div class="py-3.5 flex justify-between gap-4">
                            <dt class="text-stone-500">WhatsApp</dt>
                            <dd class="font-semibold text-[#182620] text-right">
                                {{ $profile->phone ?? '-' }}
                            </dd>
                        </div>

                        <div class="py-3.5 flex justify-between gap-4">
                            <dt class="text-stone-500">Instagram</dt>
                            <dd class="font-semibold text-[#182620] text-right">
                                {{ $profile->instagram ? '@' . ltrim($profile->instagram, '@') : '-' }}
                            </dd>
                        </div>
                    </dl>
                @endif
            </div>

        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('img[data-fallback]').forEach(function (img) {
                const applyFallback = function () {
                    const fallback = img.getAttribute('data-fallback');
                    if (fallback && img.dataset.done !== '1') {
                        img.dataset.done = '1';
                        img.src = fallback;
                    }
                };

                img.addEventListener('error', applyFallback);

                if (img.complete && img.naturalWidth === 0) {
                    applyFallback();
                }
            });
        });
    </script>
</x-app-layout>