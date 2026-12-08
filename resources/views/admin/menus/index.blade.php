<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base font-bold text-[#182620]">Daftar Menu</h1>
    </x-slot>

    @php
        $defaultMenuFallback = asset('images/LPoEtN4bgwKNe3aLVEisJN8VpROExytQr9dUtPYE.jpg');
        $pecelMenuFallback = asset('images/pecel-pakis.jpg');
    @endphp

    <div class="p-6 lg:p-8 w-full space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182620]">Katalog Makanan &amp; Minuman</h2>
                <p class="text-xs text-stone-500 mt-0.5">Kelola daftar harga, foto sajian, dan pemilihan menu andalan di Beranda</p>
            </div>
            <a href="{{ route('admin.menus.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#D97736] hover:bg-[#C26527] text-white text-xs font-semibold transition self-start sm:self-auto">
                + Tambah Menu Baru
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-[#E5E0D8] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAF9F6] border-b border-[#E5E0D8] text-[11px] font-bold uppercase tracking-wider text-stone-500">
                            <th class="py-3.5 px-6">Nama Sajian</th>
                            <th class="py-3.5 px-6">Kategori</th>
                            <th class="py-3.5 px-6">Harga</th>
                            <th class="py-3.5 px-6">Etalase Beranda</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE6] text-sm">
                        @forelse ($menus as $menu)
                            @php
                                $cleanPhoto = ltrim((string) ($menu->photo ?? ''), '/');
                                $isPecel = str_contains(strtolower($menu->name ?? ''), 'pecel');
                                $menuFallback = $isPecel ? $pecelMenuFallback : $defaultMenuFallback;

                                if ($cleanPhoto === '') {
                                    $menuSrc = $menuFallback;
                                } elseif (is_file(public_path($cleanPhoto))) {
                                    $menuSrc = asset($cleanPhoto);
                                } elseif (str_starts_with($cleanPhoto, 'storage/')) {
                                    $menuSrc = asset($cleanPhoto);
                                } else {
                                    $menuSrc = asset('storage/' . $cleanPhoto);
                                }
                            @endphp
                            <tr class="hover:bg-[#FAF9F6]/80 transition">
                                <td class="py-3.5 px-6">
                                    <div class="flex items-center gap-3.5">
                                        <div class="w-12 h-12 rounded-xl overflow-hidden bg-stone-100 border border-stone-200/60 shrink-0">
                                            <img src="{{ $menuSrc }}"
                                                 alt="{{ $menu->name }}"
                                                 data-fallback="{{ $menuFallback }}"
                                                 onerror="if(!this.dataset.done){this.dataset.done='1';this.src=this.dataset.fallback;}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                        <div class="min-w-0 max-w-md">
                                            <p class="font-bold text-[#182620] truncate">{{ $menu->name }}</p>
                                            @if ($menu->description)
                                                <p class="text-xs text-stone-500 truncate mt-0.5">{{ $menu->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-6 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-700 text-xs font-semibold">
                                        {{ $menu->category->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-6 font-bold text-[#182620] whitespace-nowrap">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-6 whitespace-nowrap">
                                    @if ($menu->is_featured)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Menu Andalan
                                        </span>
                                    @else
                                        <span class="text-xs text-stone-400">Katalog Reguler</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-6 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.menus.edit', $menu) }}"
                                           class="px-3 py-1.5 rounded-lg border border-[#E5E0D8] text-xs font-semibold text-[#182620] hover:border-[#D97736] hover:text-[#D97736] transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50/50 text-xs font-semibold text-red-600 hover:bg-red-100 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-xs text-stone-500">
                                    Belum ada data menu. Klik <strong>+ Tambah Menu Baru</strong> untuk menambahkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>