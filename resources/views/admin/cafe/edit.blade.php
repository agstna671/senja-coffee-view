<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4 py-0.5">
            <h1 class="text-lg font-bold tracking-tight text-white">
                Profil Kedai
            </h1>
            <a href="{{ route('about') }}" target="_blank"
               class="text-xs sm:text-sm font-medium text-[#E8955A] hover:underline">
                Lihat Halaman Tentang &rarr;
            </a>
        </div>
    </x-slot>

    <div class="max-w-[900px] mx-auto px-6 md:px-10 py-8 md:py-10">
        @if (session('success'))
            <div class="mb-6 px-4 py-3 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 px-4 py-3 rounded-md bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cafe.update') }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- 1. INFORMASI KEDAI -->
            <section class="space-y-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 pb-2 border-b border-[#DCD6CA]">
                    INFORMASI KEDAI
                </h2>

                <div>
                    <label for="name" class="block text-[13px] font-semibold text-[#182620]">Nama Kedai</label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', $profile->name) }}" required
                           class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tagline" class="block text-[13px] font-semibold text-[#182620]">Tagline</label>
                    <input type="text" name="tagline" id="tagline"
                           value="{{ old('tagline', $profile->tagline) }}"
                           class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                    @error('tagline') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="story" class="block text-[13px] font-semibold text-[#182620]">Cerita Singkat</label>
                    <textarea name="story" id="story" rows="3"
                              class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] leading-relaxed focus:border-[#D97736] focus:outline-none">{{ old('story', $profile->story) }}</textarea>
                    @error('story') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </section>

            <!-- 2. LOKASI & OPERASIONAL -->
            <section class="space-y-4 pt-2">
                <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 pb-2 border-b border-[#DCD6CA]">
                    LOKASI &amp; OPERASIONAL
                </h2>

                <div>
                    <label for="address" class="block text-[13px] font-semibold text-[#182620]">Alamat</label>
                    <input type="text" name="address" id="address"
                           value="{{ old('address', $profile->address) }}"
                           class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                    @error('address') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="maps_url" class="block text-[13px] font-semibold text-[#182620]">Link Google Maps</label>
                        @if ($profile->maps_url)
                            <a href="{{ $profile->maps_url }}" target="_blank"
                               class="text-xs font-medium text-[#D97736] hover:underline">
                                Buka Maps
                            </a>
                        @endif
                    </div>
                    <input type="url" name="maps_url" id="maps_url"
                           value="{{ old('maps_url', $profile->maps_url) }}"
                           class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                    @error('maps_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="open_time" class="block text-[13px] font-semibold text-[#182620]">Jam Buka</label>
                        <input type="time" name="open_time" id="open_time"
                               value="{{ old('open_time', $profile->open_time ? substr($profile->open_time, 0, 5) : '') }}"
                               class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                        @error('open_time') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="close_time" class="block text-[13px] font-semibold text-[#182620]">Jam Tutup</label>
                        <input type="time" name="close_time" id="close_time"
                               value="{{ old('close_time', $profile->close_time ? substr($profile->close_time, 0, 5) : '') }}"
                               class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                        @error('close_time') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <!-- 3. KONTAK -->
            <section class="space-y-4 pt-2">
                <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-stone-500 pb-2 border-b border-[#DCD6CA]">
                    KONTAK
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-[13px] font-semibold text-[#182620]">WhatsApp</label>
                        <input type="text" name="phone" id="phone"
                               value="{{ old('phone', $profile->phone) }}"
                               class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                        @error('phone') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="instagram" class="block text-[13px] font-semibold text-[#182620]">Instagram</label>
                        <input type="text" name="instagram" id="instagram"
                               value="{{ old('instagram', $profile->instagram) }}"
                               placeholder="@senjacoffeeview"
                               class="mt-1.5 block w-full rounded-md border border-[#D8D2C7] bg-white px-3.5 py-2 text-sm text-[#182620] focus:border-[#D97736] focus:outline-none">
                        @error('instagram') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <!-- Footer Form -->
            <div class="pt-5 border-t border-[#DCD6CA] flex items-center justify-end gap-4">
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-medium text-stone-600 hover:text-[#182620] transition">
                    Kembali
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-md bg-[#D97736] hover:bg-[#C26527] text-white text-sm font-semibold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>