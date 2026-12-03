<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />

    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="text-base font-bold text-[#182620]">Tambah Foto Galeri</h1>
            <a href="{{ route('admin.galleries.index') }}" class="text-xs font-semibold text-stone-500 hover:text-[#182620]">
                &larr; Kembali ke Galeri
            </a>
        </div>
    </x-slot>

    <div class="p-6 lg:p-8 max-w-4xl">
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E5E0D8]">
            <form id="gallery-form" action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Judul Foto</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required
                           placeholder="Contoh: Panorama City Light Malam Hari"
                           class="mt-1.5 block w-full rounded-xl border border-[#DCD6CC] bg-[#FAF9F6] px-4 py-2.5 text-sm text-[#182620] focus:border-[#D97736] focus:bg-white focus:outline-none">
                    @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="caption" class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Keterangan / Caption (Opsional)</label>
                    <textarea name="caption" id="caption" rows="2"
                              class="mt-1.5 block w-full rounded-xl border border-[#DCD6CC] bg-[#FAF9F6] px-4 py-2.5 text-sm text-[#182620] focus:border-[#D97736] focus:bg-white focus:outline-none">{{ old('caption') }}</textarea>
                </div>

                <!-- Pilihan 1: Background Utama -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_hero" value="1" {{ old('is_hero') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <div>
                            <span class="text-sm font-bold text-[#182620] block">1. Jadikan Foto Utama (Background Beranda)</span>
                            <span class="text-xs text-stone-600">Terkunci sebagai background paling atas di halaman Beranda.</span>
                        </div>
                    </label>
                </div>

                <!-- Pilihan 2: Foto Tentang Ruang Kami -->
                <div class="p-4 rounded-xl bg-[#FAF9F6] border border-[#DCD6CC]">
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_about" value="1" {{ old('is_about') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <div>
                            <span class="text-sm font-bold text-[#182620] block">2. Jadikan Foto Bagian "Tentang Ruang Kami"</span>
                            <span class="text-xs text-stone-600">Tampil sebagai foto pendamping narasi di tengah halaman Beranda dan halaman Tentang.</span>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="image-input" class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Pilih File Foto</label>
                    <input type="file" name="image" id="image-input" accept="image/*" required
                           class="mt-1.5 block w-full text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#182620] file:text-white hover:file:opacity-90">
                    @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Area Potong Gambar -->
                <div id="cropper-wrapper" class="hidden space-y-3 p-4 rounded-xl border border-[#DCD6CC] bg-[#FAF9F6]">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#182620]">Sesuaikan Area Potong Gambar:</span>
                        <div class="flex items-center gap-2 text-xs">
                            <button type="button" onclick="setRatio(16/9)" class="px-2.5 py-1 rounded-lg bg-white border border-[#DCD6CC] hover:border-[#D97736] font-semibold">16:9 (Background)</button>
                            <button type="button" onclick="setRatio(4/3)" class="px-2.5 py-1 rounded-lg bg-white border border-[#DCD6CC] hover:border-[#D97736] font-semibold">4:3 (Tentang / Galeri)</button>
                            <button type="button" onclick="setRatio(NaN)" class="px-2.5 py-1 rounded-lg bg-white border border-[#DCD6CC] hover:border-[#D97736] font-semibold">Bebas</button>
                        </div>
                    </div>
                    <div class="max-h-96 overflow-hidden bg-black/5 rounded-lg">
                        <img id="cropper-image" class="max-w-full block" alt="Preview Potong">
                    </div>
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-[#D97736] hover:bg-[#C26527] text-white text-xs font-bold transition">
                        Simpan Foto
                    </button>
                    <a href="{{ route('admin.galleries.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-stone-100 text-stone-700 text-xs font-semibold hover:bg-stone-200 transition">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script>
        let cropper = null;
        const imageInput = document.getElementById('image-input');
        const cropperWrapper = document.getElementById('cropper-wrapper');
        const cropperImage = document.getElementById('cropper-image');
        const form = document.getElementById('gallery-form');

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (event) {
                cropperImage.src = event.target.result;
                cropperWrapper.classList.remove('hidden');

                if (cropper) cropper.destroy();
                cropper = new Cropper(cropperImage, {
                    aspectRatio: 16 / 9,
                    viewMode: 1,
                    autoCropArea: 1,
                });
            };
            reader.readAsDataURL(file);
        });

        function setRatio(ratio) {
            if (cropper) cropper.setAspectRatio(ratio);
        }

        form.addEventListener('submit', function (e) {
            if (!cropper) return;
            e.preventDefault();

            cropper.getCroppedCanvas({ maxWidth: 1920, maxHeight: 1280 }).toBlob(function (blob) {
                const croppedFile = new File([blob], 'gallery-cropped.jpg', { type: 'image/jpeg' });
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);
                imageInput.files = dataTransfer.files;
                form.submit();
            }, 'image/jpeg', 0.9);
        });
    </script>
</x-app-layout>