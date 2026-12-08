@extends('layouts.public')

@section('content')

@php
    $pecelImage = asset('images/pecel-pakis.jpg');
    $defaultFallback = asset('images/LPoEtN4bgwKNe3aLVEisJN8VpROExytQr9dUtPYE.jpg');
    $heroFallback = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');

    $resolveGalleryAsset = function (?string $path, string $fallback) {
        $clean = ltrim((string) $path, '/');
        if ($clean === '') {
            return $fallback;
        }
        if (is_file(public_path($clean))) {
            return asset($clean);
        }
        return asset('storage/' . $clean);
    };
@endphp

<section x-data="{ lightboxOpen: false, activeImg: '', activeTitle: '', activeCaption: '', activeFallback: '{{ $defaultFallback }}' }"
         @keydown.escape.window="lightboxOpen = false"
         class="bg-[#F5F2EB] text-[#1C2420] min-h-screen">

    <!-- Header Galeri -->
    <div class="max-w-[1160px] mx-auto px-6 md:px-10 pt-14 pb-9 border-b border-[#DCD6CA]">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Potret &amp; Sudut Ruang</p>
        <div class="mt-2 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <h1 class="text-3xl sm:text-4xl font-bold text-[#182620] tracking-tight">
                Galeri Suasana
            </h1>
            <p class="text-[15px] text-stone-600 max-w-md leading-relaxed">
                Rekaman suasana sore hari, kabut pegunungan Muria, hingga gemerlap lampu kota dari ketinggian Desa Colo.
            </p>
        </div>
    </div>

    <!-- Koleksi Foto -->
    <div class="max-w-[1160px] mx-auto px-6 md:px-10 py-12">
        @if ($galleries->isEmpty())
            <div class="py-16 text-center text-sm text-stone-500">
                Belum ada foto yang diunggah ke galeri.
            </div>
        @else
            <div class="columns-1 sm:columns-2 gap-7 space-y-7">
                @foreach ($galleries as $item)
                    @php
                        $titleLower = strtolower($item->title ?? '');
                        $isSenja = ($item->is_hero ?? false) || str_contains($titleLower, 'senja dikala menjelang malam');
                        $isPecel = str_contains($titleLower, 'pecel');

                        $itemFallback = $isSenja
                            ? $heroFallback
                            : ($isPecel ? $pecelImage : $defaultFallback);

                        $itemSrc = $isSenja
                            ? $heroFallback
                            : ($isPecel ? $pecelImage : $resolveGalleryAsset($item->image, $itemFallback));

                        $safeTitle = json_encode($item->title ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                        $safeCaption = json_encode($item->caption ?? '', JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                        $safeSrc = json_encode($itemSrc, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                        $safeFallback = json_encode($itemFallback, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    @endphp
                    <figure @click="lightboxOpen = true; activeFallback = {{ $safeFallback }}; activeImg = {{ $safeSrc }}; activeTitle = {{ $safeTitle }}; activeCaption = {{ $safeCaption }}"
                            class="break-inside-avoid group cursor-zoom-in">
                        <div class="rounded-xl overflow-hidden bg-[#E6E1D6]">
                            <img src="{{ $itemSrc }}"
                                 alt="{{ $item->title }}"
                                 onerror="this.onerror=null;this.src='{{ $itemFallback }}';"
                                 class="w-full h-auto block group-hover:scale-[1.02] transition duration-300">
                        </div>

                        <figcaption class="mt-2.5 flex items-baseline justify-between gap-4">
                            <p class="text-sm font-semibold text-[#182620]">{{ $item->title }}</p>
                            @if ($item->caption)
                                <p class="text-xs text-stone-500 truncate max-w-xs">{{ $item->caption }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Lightbox -->
    <div x-show="lightboxOpen"
         x-transition.opacity
         @click="lightboxOpen = false"
         class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4 sm:p-8"
         style="display: none;">

        <div @click.stop class="max-w-5xl w-full space-y-3">
            <div class="flex items-center justify-between text-white">
                <div>
                    <h3 class="text-base font-semibold" x-text="activeTitle"></h3>
                    <p class="text-xs text-stone-300" x-text="activeCaption" x-show="activeCaption"></p>
                </div>
                <button type="button" @click="lightboxOpen = false"
                        class="px-3.5 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-xs font-medium text-white">
                    Tutup (Esc)
                </button>
            </div>

            <div class="rounded-xl overflow-hidden bg-black flex items-center justify-center">
                <img :src="activeImg"
                     :alt="activeTitle"
                     @error="$el.src = activeFallback"
                     class="max-h-[80vh] w-auto object-contain">
            </div>
        </div>
    </div>

</section>

@endsection