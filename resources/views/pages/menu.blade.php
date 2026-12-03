@extends('layouts.public')

@section('content')

<section x-data="{ activeCategory: 'all' }" class="bg-[#F5F2EB] text-[#1C2420] min-h-screen">

    <!-- Header Halaman Menu -->
    <div class="max-w-[1160px] mx-auto px-6 md:px-10 pt-14 pb-9 border-b border-[#DCD6CA]">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#D97736]">Sajian &amp; Seduhan</p>
        <div class="mt-2 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <h1 class="text-3xl sm:text-4xl font-bold text-[#182620] tracking-tight">
                Daftar Menu
            </h1>
            <p class="text-[15px] text-stone-600 max-w-lg leading-relaxed">
                Pilihan kopi lokal lereng Muria, racikan minuman hangat maupun dingin, hingga hidangan pendamping untuk menemani suasana senja.
            </p>
        </div>

        <!-- Filter Kategori -->
        <div class="mt-8 flex items-center gap-6 overflow-x-auto border-b border-[#E4DFD5] -mb-9 pb-px">
            <button type="button" @click="activeCategory = 'all'"
                    :class="activeCategory === 'all' ? 'border-[#182620] text-[#182620] font-semibold' : 'border-transparent text-stone-500 hover:text-[#182620]'"
                    class="pb-3.5 border-b-2 text-sm transition whitespace-nowrap">
                Semua Sajian
            </button>

            @foreach ($categories as $category)
                @if ($category->menus->isNotEmpty())
                    <button type="button" @click="activeCategory = '{{ $category->slug }}'"
                            :class="activeCategory === '{{ $category->slug }}' ? 'border-[#182620] text-[#182620] font-semibold' : 'border-transparent text-stone-500 hover:text-[#182620]'"
                            class="pb-3.5 border-b-2 text-sm transition whitespace-nowrap">
                        {{ $category->name }}
                    </button>
                @endif
            @endforeach
        </div>
    </div>

    <!-- Isi Daftar Menu -->
    <div class="max-w-[1160px] mx-auto px-6 md:px-10 py-12 space-y-12">
        @foreach ($categories as $category)
            @if ($category->menus->isNotEmpty())
                <div x-show="activeCategory === 'all' || activeCategory === '{{ $category->slug }}'"
                     x-transition.opacity.duration.150ms>

                    <!-- Judul Kategori -->
                    <div class="flex items-baseline justify-between border-b border-[#182620]/25 pb-2.5 mb-5">
                        <h2 class="text-xl sm:text-2xl font-bold text-[#182620]">{{ $category->name }}</h2>
                        <span class="text-xs font-medium text-stone-400">
                            {{ $category->menus->count() }} Pilihan
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 divide-y md:divide-y-0 divide-[#E2DDD2]">
                        @foreach ($category->menus as $menu)
                            <div class="py-4 md:border-b md:border-[#E2DDD2] flex items-start gap-4 group">

                                @if ($menu->photo)
                                    <div class="w-20 h-20 rounded-xl overflow-hidden bg-[#E6E1D6] shrink-0">
                                        <img src="{{ asset('storage/' . $menu->photo) }}"
                                             alt="{{ $menu->name }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300 {{ !$menu->is_available ? 'grayscale opacity-60' : '' }}">
                                    </div>
                                @endif

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <h3 class="text-base sm:text-[17px] font-bold text-[#182620] group-hover:text-[#D97736] transition truncate">
                                                {{ $menu->name }}
                                            </h3>
                                            @if ($menu->is_featured)
                                                <span class="text-[11px] font-semibold text-[#D97736] shrink-0">
                                                    &bull; Andalan
                                                </span>
                                            @endif
                                            @if (!$menu->is_available)
                                                <span class="text-[11px] font-semibold text-red-600 shrink-0">
                                                    (Habis)
                                                </span>
                                            @endif
                                        </div>

                                        <span class="text-[15px] font-bold text-[#182620] whitespace-nowrap">
                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    @if ($menu->description)
                                        <p class="mt-1 text-sm text-stone-600 leading-relaxed line-clamp-2">
                                            {{ $menu->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>

</section>

@endsection