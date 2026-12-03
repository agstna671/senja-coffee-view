<x-app-layout>
    <x-slot name="header">
        <h1 class="text-lg font-bold text-[#182620]">Kategori Menu</h1>
    </x-slot>

    <div class="p-6 lg:p-8 w-full space-y-6">
        <!-- Header Aksi Halaman -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-[#182620]">Daftar Kategori</h2>
                <p class="text-xs text-stone-500 mt-0.5">Kelompokkan hidangan dan minuman agar mudah dicari pengunjung</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#D97736] hover:bg-[#C26527] text-white text-xs font-semibold shadow-sm transition self-start sm:self-auto">
                + Tambah Kategori
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Tabel Kategori Modern -->
        <div class="bg-white rounded-2xl border border-[#E5E0D8] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAF9F6] border-b border-[#E5E0D8] text-[11px] font-bold uppercase tracking-wider text-stone-500">
                            <th class="py-3.5 px-6">Nama Kategori</th>
                            <th class="py-3.5 px-6">Slug URL</th>
                            <th class="py-3.5 px-6">Jumlah Item</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EFECE6] text-sm">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-[#FAF9F6]/80 transition">
                                <td class="py-4 px-6 font-bold text-[#182620]">
                                    {{ $category->name }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 rounded-md bg-stone-100 text-stone-600 font-mono text-xs">
                                        {{ $category->slug }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#182620]/10 text-[#182620]">
                                        {{ $category->menus_count ?? $category->menus()->count() }} menu
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                           class="px-3 py-1.5 rounded-lg border border-[#E5E0D8] text-xs font-semibold text-[#182620] hover:border-[#D97736] hover:text-[#D97736] transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                                <td colspan="4" class="py-10 text-center text-xs text-stone-500">
                                    Belum ada kategori. Klik <strong>+ Tambah Kategori</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>