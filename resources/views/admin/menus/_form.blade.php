<div class="space-y-5">

    <div>
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $menu->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="name" value="Nama Menu" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                      :value="old('name', $menu->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Deskripsi (opsional)" />
        <textarea id="description" name="description" rows="3"
                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-amber-500 focus:ring-amber-500">{{ old('description', $menu->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="price" value="Harga (Rp)" />
        <x-text-input id="price" name="price" type="number" min="0" class="mt-1 block w-full"
                      :value="old('price', $menu->price ?? '')" required />
        <p class="mt-1 text-xs text-gray-500">Isi angka saja, tanpa titik. Contoh: 15000</p>
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="photo" value="Foto (opsional, maks. 2 MB)" />
        @if (!empty($menu->photo))
            <img src="{{ asset('storage/' . $menu->photo) }}" alt="{{ $menu->name }}"
                 class="mt-2 w-32 h-32 object-cover rounded">
            <p class="mt-1 text-xs text-gray-500">Pilih file baru hanya jika ingin mengganti foto.</p>
        @endif
        <input id="photo" name="photo" type="file" accept="image/*" class="mt-2 block w-full text-sm">
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>

    <div class="flex flex-col gap-2">
        <input type="hidden" name="is_available" value="0">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_available" value="1"
                   @checked(old('is_available', $menu->is_available ?? true))
                   class="rounded border-gray-300 text-amber-600 focus:ring-amber-500">
            Tersedia (tampil di halaman Menu)
        </label>

        <input type="hidden" name="is_featured" value="0">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1"
                   @checked(old('is_featured', $menu->is_featured ?? false))
                   class="rounded border-gray-300 text-amber-600 focus:ring-amber-500">
            Menu andalan (tampil di Beranda)
        </label>
    </div>
</div>

<div class="flex items-center gap-3 mt-6">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('admin.menus.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
</div>