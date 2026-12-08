<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />

    @php
        $titleLower = strtolower($gallery->title ?? '');
        $cleanPath  = ltrim((string) ($gallery->image ?? ''), '/');
        $basename   = $cleanPath !== '' ? basename($cleanPath) : '';

        $fallbacks = [
            asset('images/hiruk pikuk-senja.jpg'),
            asset('images/nyemil-senja.jpg'),
            asset('images/ngemie-with-view.jpg'),
        ];
        $defaultFallback = $fallbacks[$gallery->id % count($fallbacks)];

        if (($gallery->is_hero ?? false) || str_contains($titleLower, 'senja dikala menjelang malam')) {
            $currentSrc = asset('images/FouFqPWe00FuurqbZdykHuSNR1CJR3Jl2a54YTmh.jpg');
            $defaultFallback = $currentSrc;
        } elseif (str_contains($titleLower, 'pecel')) {
            $currentSrc = asset('images/pecel-pakis.jpg');
            $defaultFallback = $currentSrc;
        } elseif ($cleanPath !== '' && is_file(public_path($cleanPath))) {
            $currentSrc = asset($cleanPath);
        } elseif ($basename !== '' && is_file(public_path('images/' . $basename))) {
            $currentSrc = asset('images/' . $basename);
        } elseif ($cleanPath !== '') {
            $currentSrc = asset('storage/' . $cleanPath);
        } else {
            $currentSrc = $defaultFallback;
        }
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between w-full">
            <h1 class="text-base font-bold text-[#182620]">Edit &amp; Atur Foto Galeri</h1>
            <a href="{{ route('admin.galleries.index') }}" class="text-xs font-semibold text-stone-500 hover:text-[#182620]">
                &larr; Kembali ke Galeri
            </a>
        </div>
    </x-slot>

    <div class="p-6 lg:p-8 max-w-4xl">
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#E5E0D8]">
            <form id="gallery-edit-form" action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="cropped_image" id="cropped-image-input">

                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Judul Foto</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $gallery->title) }}" required
                           class="mt-1.5 block w-full rounded-xl border border-[#DCD6CC] bg-[#FAF9F6] px-4 py-2.5 text-sm text-[#182620] focus:border-[#D97736] focus:bg-white focus:outline-none">
                </div>

                <div>
                    <label for="caption" class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Keterangan / Caption (Opsional)</label>
                    <textarea name="caption" id="caption" rows="2"
                              class="mt-1.5 block w-full rounded-xl border border-[#DCD6CC] bg-[#FAF9F6] px-4 py-2.5 text-sm text-[#182620] focus:border-[#D97736] focus:bg-white focus:outline-none">{{ old('caption', $gallery->caption) }}</textarea>
                </div>

                <!-- Pilihan 1: Background Utama -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200">
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_hero" value="1" {{ old('is_hero', $gallery->is_hero) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <div>
                            <span class="text-sm font-bold text-[#182620] block">1. Jadikan Foto Utama (Background Beranda)</span>
                            <span class="text-xs text-stone-600">Tandai sebagai background utama di bagian paling atas Beranda.</span>
                        </div>
                    </label>
                </div>

                <!-- Pilihan 2: Foto Tentang Ruang Kami -->
                <div class="p-4 rounded-xl bg-[#FAF9F6] border border-[#DCD6CC]">
                    <label class="inline-flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_about" value="1" {{ old('is_about', $gallery->is_about) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <div>
                            <span class="text-sm font-bold text-[#182620] block">2. Jadikan Foto Bagian "Tentang Ruang Kami"</span>
                            <span class="text-xs text-stone-600">Tampil sebagai foto pendamping narasi di tengah halaman Beranda dan halaman Tentang.</span>
                        </div>
                    </label>
                </div>

                <!-- Preview & Tombol Potong Foto Saat Ini -->
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Foto Saat Ini</label>
                        <button type="button" id="btn-crop-existing"
                                class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#182620] text-white hover:opacity-90 transition">
                            Potong / Sesuaikan Ukuran Foto Ini
                        </button>
                    </div>

                    <div id="current-preview" class="w-72 aspect-[16/10] rounded-xl overflow-hidden border border-[#DCD6CC] bg-[#FAF9F6]">
                        <img id="current-preview-img"
                             src="{{ $currentSrc }}"
                             alt="{{ $gallery->title }}"
                             onerror="this.onerror=null;this.src='{{ $defaultFallback }}';"
                             class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Area Cropper -->
                <div id="cropper-wrapper" class="hidden space-y-3 p-4 rounded-xl border border-[#DCD6CC] bg-[#FAF9F6]">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-[#182620]">Geser / tarik sisi kotak untuk menyesuaikan area gambar:</span>
                        <div class="flex items-center gap-2 text-xs">
                            <button type="button" id="ratio-16-9" onclick="setRatio(16/9, 'ratio-16-9')"
                                    class="ratio-btn px-2.5 py-1 rounded-lg bg-[#D97736] text-white border border-[#D97736] font-semibold">
                                16:9 (Background)
                            </button>
                            <button type="button" id="ratio-4-3" onclick="setRatio(4/3, 'ratio-4-3')"
                                    class="ratio-btn px-2.5 py-1 rounded-lg bg-white text-[#182620] border border-[#DCD6CC] hover:border-[#D97736] font-semibold">
                                4:3 (Tentang / Galeri)
                            </button>
                            <button type="button" id="ratio-free" onclick="setRatio(NaN, 'ratio-free')"
                                    class="ratio-btn px-2.5 py-1 rounded-lg bg-white text-[#182620] border border-[#DCD6CC] hover:border-[#D97736] font-semibold">
                                Bebas
                            </button>
                        </div>
                    </div>
                    <div class="max-h-96 overflow-hidden bg-black/5 rounded-lg">
                        <img id="cropper-image" src="{{ $currentSrc }}" crossorigin="anonymous" class="max-w-full block" alt="Area Potong">
                    </div>
                </div>

                <div>
                    <label for="image-input" class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Atau Ganti dengan Foto Baru (Opsional)</label>
                    <input type="file" name="image" id="image-input" accept="image/*"
                           class="mt-1.5 block w-full text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-100 file:text-[#182620] hover:file:bg-stone-200">
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" id="submit-btn"
                            class="px-6 py-2.5 rounded-xl bg-[#D97736] hover:bg-[#C26527] text-white text-xs font-bold transition">
                        Simpan Perubahan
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
        let isSubmitting = false;
        let activeRatio = 16 / 9;

        const imageInput = document.getElementById('image-input');
        const croppedImageInput = document.getElementById('cropped-image-input');
        const cropperWrapper = document.getElementById('cropper-wrapper');
        const cropperImage = document.getElementById('cropper-image');
        const currentPreview = document.getElementById('current-preview');
        const currentPreviewImg = document.getElementById('current-preview-img');
        const btnCropExisting = document.getElementById('btn-crop-existing');
        const form = document.getElementById('gallery-edit-form');
        const submitBtn = document.getElementById('submit-btn');

        function highlightRatioButton(btnId) {
            document.querySelectorAll('.ratio-btn').forEach(btn => {
                btn.classList.remove('bg-[#D97736]', 'text-white', 'border-[#D97736]');
                btn.classList.add('bg-white', 'text-[#182620]', 'border-[#DCD6CC]');
            });
            const activeBtn = document.getElementById(btnId);
            if (activeBtn) {
                activeBtn.classList.remove('bg-white', 'text-[#182620]', 'border-[#DCD6CC]');
                activeBtn.classList.add('bg-[#D97736]', 'text-white', 'border-[#D97736]');
            }
        }

        function initCropper(src) {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            cropperWrapper.classList.remove('hidden');
            currentPreview.classList.add('hidden');
            activeRatio = 16 / 9;
            highlightRatioButton('ratio-16-9');

            cropperImage.onload = function () {
                if (!cropperImage.naturalWidth) return;
                cropper = new Cropper(cropperImage, {
                    aspectRatio: activeRatio,
                    viewMode: 1,
                    autoCropArea: 0.85,
                    movable: true,
                    scalable: true,
                    zoomable: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                });
            };
            cropperImage.src = src;
            if (cropperImage.complete && cropperImage.naturalWidth > 0) {
                cropperImage.onload();
            }
        }

        btnCropExisting.addEventListener('click', function () {
            croppedImageInput.value = '';
            const activeSrc = (currentPreviewImg && currentPreviewImg.currentSrc)
                ? currentPreviewImg.currentSrc
                : "{{ $currentSrc }}";
            initCropper(activeSrc);
        });

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            croppedImageInput.value = '';
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            cropperWrapper.classList.add('hidden');
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (event) {
                initCropper(event.target.result);
            };
            reader.readAsDataURL(file);
        });

        function setRatio(ratio, btnId) {
            activeRatio = ratio;
            if (btnId) highlightRatioButton(btnId);
            if (cropper) {
                cropper.setAspectRatio(ratio);
            }
        }

        form.addEventListener('submit', function (e) {
            if (isSubmitting) return;
            if (cropper && !cropperWrapper.classList.contains('hidden') && cropperImage.naturalWidth > 0) {
                e.preventDefault();
                isSubmitting = true;
                submitBtn.disabled = true;
                try {
                    const canvas = cropper.getCroppedCanvas({
                        maxWidth: 1920,
                        maxHeight: 1080,
                        imageSmoothingQuality: 'high',
                    });
                    if (canvas && canvas.width > 0 && canvas.height > 0) {
                        croppedImageInput.value = canvas.toDataURL('image/jpeg', 0.9);
                    }
                } catch (err) {
                    console.error(err);
                }
                form.submit();
            } else {
                isSubmitting = true;
                submitBtn.disabled = true;
            }
        });
    </script>
</x-app-layout>