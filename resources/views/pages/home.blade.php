@extends('layouts.public')

@section('content')

@php
    $featuredMenus = $featuredMenus
        ?? $menus
        ?? \App\Models\Menu::with('category')->where('is_featured', true)->limit(6)->get();

    $heroGallery = \App\Models\Gallery::where('is_hero', true)->first()
        ?? \App\Models\Gallery::first();

    $aboutGallery = \App\Models\Gallery::where('is_about', true)->first()
        ?? \App\Models\Gallery::when($heroGallery, fn ($q) => $q->where('id', '!=', $heroGallery->id))->first()
        ?? $heroGallery;

    $homeGalleries = \App\Models\Gallery::latest()->take(6)->get();

    $heroImage       = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');
    $pecelImage      = asset('images/pecel-pakis.jpg');
    $hirukPikukImage = asset('images/hiruk pikuk-senja.jpg');
    $nyemilImage     = asset('images/nyemil-senja.jpg');
    $ngemieImage     = asset('images/ngemie-with-view.jpg');

    $fallbackPool = [
        $hirukPikukImage,
        $ngemieImage,
        $nyemilImage,
        $pecelImage,
    ];
    $aboutFallbackImage = $hirukPikukImage;

    $resolveAssetUrl = function (?string $path, string $fallback) {
        $clean = ltrim((string) $path, '/');
        if ($clean === '') {
            return $fallback;
        }
        if (is_file(public_path($clean))) {
            return asset($clean);
        }
        $basename = basename($clean);
        if ($basename !== '' && is_file(public_path('images/' . $basename))) {
            return asset('images/' . $basename);
        }
        return asset('storage/' . $clean);
    };
@endphp

<!-- 1. HERO -->
<section class="relative min-h-[500px] md:h-[590px] flex items-center bg-[#182620] text-white overflow-hidden">
    <img src="{{ $heroImage }}"
         alt="{{ $profile->name ?? 'Senja Coffee View' }}"
         onerror="this.onerror=null;this.src='{{ $hirukPikukImage }}';"
         class="absolute inset-0 w-full h-full object-cover object-center">
    <div class="absolute inset-0 bg-gradient-to-r from-[#111B16]/85 via-[#111B16]/45 to-transparent"></div>

    <div class="relative z-10 w-full max-w-[1160px] mx-auto px-6 md:px-10">
        <div class="max-w-xl">
            <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.22em] text-[#F2A672]">
                Desa Colo &bull; Lereng Muria, Kudus
            </p>

            <h1 class="mt-2.5 text-3xl sm:text-4xl md:text-[45px] font-bold tracking-tight leading-[1.15] text-white">
                {{ $profile->name ?? 'Senja Coffee View' }}
            </h1>

            <p class="mt-3 text-base sm:text-lg md:text-[19px] font-medium text-stone-100 leading-snug">
                {{ $profile->tagline ?? 'Ngopi santai sambil menikmati city light dari lereng Muria.' }}
            </p>

            <p class="mt-2.5 text-sm md:text-[15px] text-stone-200/90 leading-relaxed line-clamp-2">
                {{ $profile->story ?? 'Ruang singgah terbuka di kawasan sejuk Desa Colo dengan seduhan kopi hangat dan panorama gemerlap lampu kota dari ketinggian.' }}
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3.5">
                <a href="{{ route('menu') }}"
                   class="px-5 py-2.5 rounded-lg bg-[#D97736] hover:bg-[#C26527] text-white text-[13.5px] font-semibold transition">
                    Lihat Daftar Menu
                </a>
                <a href="{{ route('about') }}"
                   class="px-5 py-2.5 rounded-lg bg-[#182620]/80 hover:bg-[#182620] border border-white/25 text-white text-[13.5px] font-medium transition">
                    Lokasi &amp; Jam Buka
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. SECTION -->
<section class="py-12 md:py-16 border-b border-[#E2DDD2]">
    <div class="max-w-[1160px] mx-auto px-6 md:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-9 lg:gap-12 items-center">
            @php
                $aboutSrc = ($aboutGallery && $aboutGallery->image)
                    ? $resolveAssetUrl($aboutGallery->image, $aboutFallbackImage)
                    : $aboutFallbackImage;
            @endphp
            <div class="lg:col-span-6">
                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#E6E1D6]">
                    <img src="{{ $aboutSrc }}"
                         alt="{{ $aboutGallery->title ?? 'Suasana Senja Coffee View' }}"
                         data-fallback="{{ $aboutFallbackImage }}"
                         onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                         class="w-full h-full object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 space-y-3.5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">
                    Tentang Ruang Kami
                </p>
                <h2 class="text-2xl sm:text-[28px] font-bold text-[#182620] leading-snug">
                    Tempat singgah tenang menikmati senja dan gemerlap kota dari ketinggian.
                </h2>
                <p class="text-[15px] text-stone-700 leading-relaxed">
                    {{ $profile->story ?? 'Terletak di kawasan sejuk Desa Colo, Senja Coffee View menghadirkan ruang singgah terbuka dengan pemandangan alam pegunungan dan panorama gemerlap lampu kota saat senja hingga malam hari.' }}
                </p>

                <div class="pt-3 flex flex-wrap items-center gap-x-8 gap-y-2 text-sm text-stone-600 border-t border-[#E2DDD2]">
                    @if ($profile && $profile->open_time && $profile->close_time)
                        <p>
                            <span class="font-semibold text-[#182620]">Jam Buka:</span>
                            {{ \Carbon\Carbon::parse($profile->open_time)->format('H.i') }} &ndash; {{ \Carbon\Carbon::parse($profile->close_time)->format('H.i') }} WIB
                        </p>
                    @endif
                    <a href="{{ route('about') }}" class="font-semibold text-[#182620] hover:text-[#D97736] transition">
                        Selengkapnya &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. MENU ANDALAN -->
<section class="py-16 md:py-20 border-b border-[#E2DDD2]">
    <div class="max-w-[1160px] mx-auto px-6 md:px-10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Pilihan Favorit</p>
                <h2 class="mt-1.5 text-2xl sm:text-3xl font-bold text-[#182620]">Menu Andalan</h2>
            </div>
            <a href="{{ route('menu') }}" class="text-sm font-semibold text-[#182620] hover:text-[#D97736] transition">
                Lihat Semua Menu &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach ($featuredMenus as $menu)
                @php
                    $menuNameLower = strtolower($menu->name ?? '');
                    $menuFallback = str_contains($menuNameLower, 'pecel')
                        ? $pecelImage
                        : (str_contains($menuNameLower, 'mie') || str_contains($menuNameLower, 'ngemie')
                            ? $ngemieImage
                            : (str_contains($menuNameLower, 'nyemil') || str_contains($menuNameLower, 'tahu')
                                ? $nyemilImage
                                : $fallbackPool[$loop->index % count($fallbackPool)]));

                    $menuSrc = $menu->photo
                        ? (str_contains($menuNameLower, 'pecel') ? $pecelImage : $resolveAssetUrl($menu->photo, $menuFallback))
                        : $menuFallback;
                @endphp
                <article class="group flex flex-col">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-[#E6E1D6]">
                        @if ($menu->photo)
                            <img src="{{ $menuSrc }}"
                                 alt="{{ $menu->name }}"
                                 data-fallback="{{ $menuFallback }}"
                                 onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                 class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
                        @endif
                    </div>

                    <div class="pt-3.5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-baseline justify-between gap-3">
                                <h3 class="text-[17px] font-bold text-[#182620] group-hover:text-[#D97736] transition">
                                    {{ $menu->name }}
                                </h3>
                                <span class="text-[15px] font-bold text-[#182620] whitespace-nowrap">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($menu->description)
                                <p class="mt-1.5 text-sm text-stone-600 leading-relaxed line-clamp-2">
                                    {{ $menu->description }}
                                </p>
                            @endif
                        </div>

                        <p class="mt-2 text-xs font-medium text-stone-400">
                            {{ $menu->category->name ?? '' }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. SUDUT & SUASANA -->
<section class="py-16 md:py-20">
    <div class="max-w-[1160px] mx-auto px-6 md:px-10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Potret</p>
                <h2 class="mt-1.5 text-2xl sm:text-3xl font-bold text-[#182620]">Sudut &amp; Suasana</h2>
            </div>
            <a href="{{ route('gallery') }}" class="text-sm font-semibold text-[#182620] hover:text-[#D97736] transition">
                Buka Galeri Lengkap &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($homeGalleries as $item)
                @php
                    $titleLower   = strtolower($item->title ?? '');
                    $cleanPath    = ltrim((string) ($item->image ?? ''), '/');
                    $basename     = $cleanPath !== '' ? basename($cleanPath) : '';

                    $isSenja      = ($item->is_hero ?? false) || str_contains($titleLower, 'senja dikala menjelang malam');
                    $isPecel      = str_contains($titleLower, 'pecel');
                    $isHirukPikuk = str_contains($titleLower, 'hiruk pikuk');
                    $isCitylight  = str_contains($titleLower, 'citylight');
                    $isNyemil     = str_contains($titleLower, 'nyemil');
                    $isNgemie     = str_contains($titleLower, 'ngemie');

                    if ($isSenja) {
                        $galleryFallback = $heroImage;
                    } elseif ($isPecel) {
                        $galleryFallback = $pecelImage;
                    } elseif ($isHirukPikuk) {
                        $galleryFallback = $hirukPikukImage;
                    } elseif ($isCitylight) {
                        $galleryFallback = $ngemieImage;
                    } elseif ($isNyemil) {
                        $galleryFallback = $nyemilImage;
                    } elseif ($isNgemie) {
                        $galleryFallback = $ngemieImage;
                    } else {
                        $galleryFallback = $fallbackPool[$loop->index % count($fallbackPool)];
                    }

                    if ($isSenja) {
                        $gallerySrc = $heroImage;
                    } elseif ($isPecel) {
                        $gallerySrc = $pecelImage;
                    } elseif ($isHirukPikuk && is_file(public_path('images/hiruk pikuk-senja.jpg'))) {
                        $gallerySrc = $hirukPikukImage;
                    } elseif ($isCitylight && is_file(public_path('images/ngemie-with-view.jpg'))) {
                        $gallerySrc = $ngemieImage;
                    } else {
                        $gallerySrc = $resolveAssetUrl($item->image, $galleryFallback);
                    }
                @endphp
                <figure class="group">
                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-[#E6E1D6]">
                        <img src="{{ $gallerySrc }}"
                             alt="{{ $item->title }}"
                             data-fallback="{{ $galleryFallback }}"
                             onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                             class="w-full h-full object-cover group-hover:scale-[1.03] transition duration-300">
                    </div>
                    <figcaption class="mt-2.5 text-sm font-medium text-[#182620]">
                        {{ $item->title }}
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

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

@endsection