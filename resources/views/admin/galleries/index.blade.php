<x-app-layout>
    @php
        $heroGallery  = $galleries->firstWhere('is_hero', true);
        $aboutGallery = $galleries->firstWhere('is_about', true);

        $heroImage     = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');
        $aboutFallback = asset('images/LPoEtN4bgwKNe3aLVEisJN8VpROExytQr9dUtPYE.jpg');
        $pecelImage    = asset('images/pecel-pakis.jpg');

        $resolveGalleryUrl = function (?string $path, string $fallback) {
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
            return $fallback;
        };
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-lg font-bold tracking-tight text-white">
                Galeri Suasana
            </h1>
            <a href="{{ route('admin.galleries.create') }}"
               class="px-4 py-2 rounded-lg bg-[#D97736] hover:bg-[#C26527] text-white text-xs sm:text-sm font-semibold transition">
                + Tambah Foto
            </a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-6 md:px-10 py-10 space-y-12">

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- 1. Penempatan Utama di Halaman Depan -->
        <section class="space-y-5 pb-10 border-b border-[#DCD6CA]">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Penempatan Beranda</p>
                <h2 class="mt-1 text-2xl font-bold text-[#182620]">Foto Utama Terpilih</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Slot Background Utama -->
                <div class="lg:col-span-7 space-y-3">
                    <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#E6E1D6] relative">
                        @if ($heroGallery)
                            <img src="{{ $heroImage }}"
                                 alt="{{ $heroGallery->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-sm text-stone-400">
                                Belum ada foto background utama
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-[#D97736]">
                                Background Utama
                            </span>
                            <p class="text-base font-bold text-[#182620]">
                                {{ $heroGallery->title ?? 'Belum dipilih' }}
                            </p>
                        </div>
                        @if ($heroGallery)
                            <a href="{{ route('admin.galleries.edit', $heroGallery) }}"
                               class="text-sm font-semibold text-[#182620] hover:text-[#D97736] transition shrink-0">
                                Edit &amp; Potong &rarr;
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Slot Foto Tentang Kami -->
                <div class="lg:col-span-5 space-y-3">
                    @php
                        $aboutSrc = $aboutGallery
                            ? $resolveGalleryUrl($aboutGallery->image, $aboutFallback)
                            : $aboutFallback;
                    @endphp
                    <div class="aspect-[4/3] rounded-xl overflow-hidden bg-[#E6E1D6] relative">
                        @if ($aboutGallery)
                            <img src="{{ $aboutSrc }}"
                                 alt="{{ $aboutGallery->title }}"
                                 data-fallback="{{ $aboutFallback }}"
                                 onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-sm text-stone-400">
                                Belum ada foto tentang kami
                            </div>
                        @endif
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500">
                                Foto Tentang Kami
                            </span>
                            <p class="text-base font-bold text-[#182620] truncate">
                                {{ $aboutGallery->title ?? 'Belum dipilih' }}
                            </p>
                        </div>
                        @if ($aboutGallery)
                            <a href="{{ route('admin.galleries.edit', $aboutGallery) }}"
                               class="text-sm font-semibold text-[#182620] hover:text-[#D97736] transition shrink-0">
                                Edit &amp; Potong &rarr;
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. Daftar Kurasi Seluruh Foto Galeri (Tanpa Kotak Berbingkai Penuh) -->
        <section class="space-y-6">
            <div class="flex items-baseline justify-between border-b border-[#182620]/20 pb-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Arsip Visual</p>
                    <h2 class="mt-1 text-2xl font-bold text-[#182620]">Seluruh Foto Suasana ({{ $galleries->count() }})</h2>
                </div>
            </div>

            @if ($galleries->isEmpty())
                <div class="py-12 text-center text-sm text-stone-500">
                    Belum ada foto di galeri. Klik <strong>+ Tambah Foto</strong> untuk mengunggah.
                </div>
            @else
                <div class="divide-y divide-[#E2DDD2]">
                    @foreach ($galleries as $gallery)
                        @php
                            $titleLower = strtolower($gallery->title ?? '');
                            $isSenjaHero = ($gallery->is_hero ?? false) || str_contains($titleLower, 'senja dikala menjelang malam');
                            $isPecel = str_contains($titleLower, 'pecel');
                            $itemFallback = $isPecel ? $pecelImage : $aboutFallback;

                            $primarySrc = $isSenjaHero
                                ? $heroImage
                                : ($isPecel ? $pecelImage : $resolveGalleryUrl($gallery->image, $itemFallback));
                        @endphp
                        <article class="py-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                            <!-- Foto -->
                            <div class="md:col-span-4">
                                <div class="aspect-[16/10] rounded-xl overflow-hidden bg-[#E6E1D6]">
                                    <img src="{{ $primarySrc }}"
                                         alt="{{ $gallery->title }}"
                                         data-fallback="{{ $itemFallback }}"
                                         onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                         class="w-full h-full object-cover">
                                </div>
                            </div>

                            <!-- Judul, Keterangan, & Status -->
                            <div class="md:col-span-5 space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-bold text-[#182620]">
                                        {{ $gallery->title }}
                                    </h3>
                                    @if ($gallery->is_hero)
                                        <span class="text-xs font-semibold text-[#182620] bg-[#E6E1D6] px-2.5 py-0.5 rounded-md">
                                            Background Utama
                                        </span>
                                    @endif
                                    @if ($gallery->is_about)
                                        <span class="text-xs font-semibold text-[#D97736] bg-[#D97736]/10 px-2.5 py-0.5 rounded-md">
                                            Foto Tentang Kami
                                        </span>
                                    @endif
                                </div>

                                @if ($gallery->caption)
                                    <p class="text-sm text-stone-600 leading-relaxed">
                                        {{ $gallery->caption }}
                                    </p>
                                @else
                                    <p class="text-xs text-stone-400">
                                        Foto suasana Senja Coffee View
                                    </p>
                                @endif
                            </div>

                            <!-- Aksi Penempatan & Pengelolaan -->
                            <div class="md:col-span-3 flex flex-col sm:flex-row md:flex-col items-stretch sm:items-center md:items-end justify-end gap-2.5">
                                <div class="flex items-center gap-2">
                                    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $gallery->title }}">
                                        <input type="hidden" name="caption" value="{{ $gallery->caption }}">
                                        <input type="hidden" name="is_hero" value="1">
                                        <input type="hidden" name="is_about" value="{{ $gallery->is_about ? 1 : 0 }}">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $gallery->is_hero ? 'bg-[#182620] text-[#E8955A]' : 'border border-[#DCD6CA] text-[#182620] hover:border-[#182620]' }}">
                                            {{ $gallery->is_hero ? 'BG Utama Aktif' : 'Set BG Utama' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="title" value="{{ $gallery->title }}">
                                        <input type="hidden" name="caption" value="{{ $gallery->caption }}">
                                        <input type="hidden" name="is_hero" value="{{ $gallery->is_hero ? 1 : 0 }}">
                                        <input type="hidden" name="is_about" value="1">
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-semibold transition {{ $gallery->is_about ? 'bg-[#D97736] text-white' : 'border border-[#DCD6CA] text-[#182620] hover:border-[#D97736]' }}">
                                            {{ $gallery->is_about ? 'Tentang Aktif' : 'Set Foto Tentang' }}
                                        </button>
                                    </form>
                                </div>

                                <div class="flex items-center gap-4 text-xs pt-0.5">
                                    <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                       class="font-semibold text-stone-700 hover:text-[#D97736] transition">
                                        Edit &amp; Potong
                                    </a>

                                    <form action="{{ route('admin.galleries.destroy', $gallery) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-semibold text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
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