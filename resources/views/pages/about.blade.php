@extends('layouts.public')

@section('content')

@php
    $heroBannerImage = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');
    $editorialFallbackImage = asset('images/LPoEtN4bgwKNe3aLVEisJN8VpROExytQr9dUtPYE.jpg');
    $pecelImage = asset('images/pecel-pakis.jpg');

    $resolveAboutAsset = function (?string $path, string $fallback) {
        $clean = ltrim((string) $path, '/');
        if ($clean === '') {
            return $fallback;
        }
        if (is_file(public_path($clean))) {
            return asset($clean);
        }
        return asset('storage/' . $clean);
    };

    $bannerPhoto = \App\Models\Gallery::where('is_hero', true)->first()
        ?? \App\Models\Gallery::first();

    $editorialPhoto = \App\Models\Gallery::where('is_about', true)->first()
        ?? \App\Models\Gallery::when($bannerPhoto, fn ($q) => $q->where('id', '!=', $bannerPhoto->id))->first()
        ?? $bannerPhoto;

    $bannerTitleLower = strtolower($bannerPhoto->title ?? '');
    $bannerSrc = ($bannerPhoto && ($bannerPhoto->is_hero ?? false || str_contains($bannerTitleLower, 'senja dikala menjelang malam')))
        ? $heroBannerImage
        : (($bannerPhoto && $bannerPhoto->image)
            ? $resolveAboutAsset($bannerPhoto->image, $heroBannerImage)
            : $heroBannerImage);

    $editorialTitleLower = strtolower($editorialPhoto->title ?? '');
    $editorialFallback = str_contains($editorialTitleLower, 'pecel')
        ? $pecelImage
        : $editorialFallbackImage;
    $editorialSrc = ($editorialPhoto && $editorialPhoto->image)
        ? (str_contains($editorialTitleLower, 'pecel')
            ? $pecelImage
            : $resolveAboutAsset($editorialPhoto->image, $editorialFallback))
        : $editorialFallbackImage;

    $waNumber = preg_replace('/[^0-9]/', '', $profile->phone ?? '');
    if (str_starts_with($waNumber, '0')) {
        $waNumber = '62' . substr($waNumber, 1);
    }

    $tiktokHandle = ltrim(trim($profile->instagram ?? 'senjacoffe0'), '@');
    if ($tiktokHandle === '') {
        $tiktokHandle = 'senjacoffe0';
    }
    $tiktokUrl = 'https://www.tiktok.com/@' . $tiktokHandle;
@endphp

<!-- Header Halaman Tentang & Lokasi -->
<section class="relative bg-[#182620] text-white border-b border-[#25372F] overflow-hidden">
    <img src="{{ $bannerSrc }}"
         alt="{{ $profile->name ?? 'Senja Coffee View' }}"
         data-fallback="{{ $heroBannerImage }}"
         onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
         class="absolute inset-0 w-full h-full object-cover object-center">
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-[#111B16]/90 via-[#111B16]/65 to-[#111B16]/30"></div>

    <div class="relative z-10 w-full px-6 md:px-14 py-14 md:py-16">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#F2A672]">
                Profil &amp; Kunjungan
            </p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-bold tracking-tight text-white">
                {{ $profile->name ?? 'Senja Coffee View' }}
            </h1>
            <p class="mt-2.5 text-[15px] sm:text-base text-stone-200 max-w-xl leading-relaxed">
                {{ $profile->tagline ?? 'Ngopi santai sambil menikmati city light dari lereng Muria' }}
            </p>
        </div>
    </div>
</section>

<!-- Konten Utama -->
<section class="bg-[#F5F2EB] text-[#1C2420] py-14 md:py-18">
    <div class="max-w-[1160px] mx-auto px-6 md:px-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <!-- KOLOM KIRI -->
            <div class="lg:col-span-6 space-y-5">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">
                    Tentang Tempat
                </p>
                <h2 class="text-2xl sm:text-[28px] font-bold text-[#182620] leading-snug">
                    Ruang singgah terbuka di ketinggian Kudus untuk menikmati senja dan suasana tenang.
                </h2>

                <div class="text-[15px] text-stone-700 leading-relaxed space-y-4">
                    <p>
                        {{ $profile->story ?? 'Terletak di kawasan sejuk Desa Colo, Senja Coffee View menghadirkan ruang singgah terbuka dengan pemandangan alam pegunungan dan panorama gemerlap lampu kota saat senja hingga malam hari.' }}
                    </p>
                    <p>
                        Cocok untuk melepas penat sore hari, berbincang santai bersama teman, maupun menikmati udara sejuk lereng Muria ditemani seduhan kopi hangat dan hidangan pendamping.
                    </p>
                </div>

                @if ($editorialPhoto && $editorialPhoto->image)
                    <figure class="pt-2">
                        <div class="aspect-[16/11] rounded-xl overflow-hidden bg-[#E6E1D6]">
                            <img src="{{ $editorialSrc }}"
                                 alt="{{ $editorialPhoto->title }}"
                                 data-fallback="{{ $editorialFallback }}"
                                 onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                 class="w-full h-full object-cover">
                        </div>
                        @if ($editorialPhoto->title)
                            <figcaption class="mt-2.5 text-xs text-stone-500">
                                {{ $editorialPhoto->title }} &mdash; Senja Coffee View, Desa Colo
                            </figcaption>
                        @endif
                    </figure>
                @endif
            </div>

            <!-- KOLOM KANAN -->
            <div class="lg:col-span-6 lg:pl-8 lg:border-l border-[#DCD6CA] space-y-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-stone-500">
                        Informasi &amp; Lokasi
                    </p>

                    <dl class="mt-4 divide-y divide-[#DCD6CA] border-y border-[#DCD6CA] text-[15px]">
                        <div class="py-3.5 flex justify-between gap-4">
                            <dt class="text-stone-500">Jam Buka</dt>
                            <dd class="font-semibold text-[#182620] text-right">
                                Setiap Hari,
                                {{ $profile->open_time ? \Carbon\Carbon::parse($profile->open_time)->format('H.i') : '15.00' }}
                                &ndash;
                                {{ $profile->close_time ? \Carbon\Carbon::parse($profile->close_time)->format('H.i') : '23.00' }} WIB
                            </dd>
                        </div>

                        <div class="py-3.5 flex justify-between gap-4">
                            <dt class="text-stone-500 shrink-0">Alamat</dt>
                            <dd class="font-semibold text-[#182620] text-right leading-relaxed">
                                {{ $profile->address ?? 'Desa Colo, Kecamatan Dawe, Kabupaten Kudus' }}
                            </dd>
                        </div>

                        @if ($profile->phone)
                            <div class="py-3.5 flex justify-between gap-4">
                                <dt class="text-stone-500">WhatsApp</dt>
                                <dd class="font-semibold text-[#182620] text-right">
                                    <a href="https://wa.me/{{ $waNumber }}" target="_blank"
                                       class="hover:text-[#D97736] transition">
                                        {{ $profile->phone }}
                                    </a>
                                </dd>
                            </div>
                        @endif

                        @if ($tiktokHandle)
                            <div class="py-3.5 flex justify-between gap-4">
                                <dt class="text-stone-500">TikTok</dt>
                                <dd class="font-semibold text-[#182620] text-right">
                                    <a href="{{ $tiktokUrl }}" target="_blank"
                                       class="hover:text-[#D97736] transition">
                                        {{ '@' . $tiktokHandle }}
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <!-- Tombol Aksi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @if ($profile->maps_url)
                        <a href="{{ $profile->maps_url }}" target="_blank"
                           class="py-3 px-5 rounded-lg bg-[#182620] hover:bg-[#23362E] text-white text-sm font-semibold text-center transition">
                            Buka Google Maps
                        </a>
                    @endif

                    @if ($waNumber)
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank"
                           class="py-3 px-5 rounded-lg border border-[#182620]/30 hover:border-[#D97736] hover:text-[#D97736] text-[#182620] text-sm font-semibold text-center transition">
                            Hubungi via WhatsApp
                        </a>
                    @endif
                </div>

                <!-- Peta Lokasi -->
                <div class="space-y-2">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Peta Lokasi</p>
                    <div class="h-80 sm:h-96 rounded-xl overflow-hidden border border-[#DCD6CA] bg-[#E6E1D6]">
                        <iframe
                            src="https://maps.google.com/maps?q=Senja%20Coffee%20View%20Colo%20Kudus&t=&z=15&ie=UTF8&iwloc=&output=embed"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi Senja Coffee View">
                        </iframe>
                    </div>
                </div>
            </div>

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