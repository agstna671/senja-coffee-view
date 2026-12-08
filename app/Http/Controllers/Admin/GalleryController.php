<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::orderByDesc('is_hero')
            ->orderByDesc('is_about')
            ->latest()
            ->get();

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'caption'       => ['nullable', 'string', 'max:300'],
            'cropped_image' => ['nullable', 'string'],
            'image'         => ['required_without:cropped_image', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $isHero  = $request->boolean('is_hero');
        $isAbout = $request->boolean('is_about');

        $this->resetFeaturedFlags($isHero, $isAbout);

        $path = $this->resolveUploadedImage($request);

        if (! $path || ! Storage::disk('public')->exists($path)) {
            return back()->withInput()->withErrors([
                'image' => 'File gambar gagal disimpan ke folder galeri.',
            ]);
        }

        Gallery::create([
            'title'    => $data['title'],
            'caption'  => $data['caption'] ?? null,
            'image'    => $path,
            'is_hero'  => $isHero,
            'is_about' => $isAbout,
        ]);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title'         => ['required', 'string', 'max:150'],
            'caption'       => ['nullable', 'string', 'max:300'],
            'cropped_image' => ['nullable', 'string'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $isHero  = $request->boolean('is_hero');
        $isAbout = $request->boolean('is_about');

        $this->resetFeaturedFlags($isHero, $isAbout, $gallery->id);

        $updateData = [
            'title'    => $data['title'],
            'caption'  => $data['caption'] ?? null,
            'is_hero'  => $isHero,
            'is_about' => $isAbout,
        ];

        $newPath = $this->resolveUploadedImage($request);

        if ($newPath) {
            if (! Storage::disk('public')->exists($newPath)) {
                return back()->withInput()->withErrors([
                    'image' => 'File gambar hasil edit gagal disimpan.',
                ]);
            }

            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }

            $updateData['image'] = $newPath;
        }

        $gallery->update($updateData);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function resetFeaturedFlags(bool $isHero, bool $isAbout, ?int $ignoreId = null): void
    {
        if ($isHero) {
            Gallery::when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('is_hero', true)
                ->update(['is_hero' => false]);
        }

        if ($isAbout) {
            Gallery::when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('is_about', true)
                ->update(['is_about' => false]);
        }
    }

    private function resolveUploadedImage(Request $request): ?string
    {
        if ($request->filled('cropped_image')) {
            return $this->storeCroppedImage($request->input('cropped_image'));
        }

        if ($request->hasFile('image')) {
            return $request->file('image')->store('galleries', 'public');
        }

        return null;
    }

    private function storeCroppedImage(string $dataUrl): ?string
    {
        if (! preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/i', $dataUrl, $matches)) {
            return null;
        }

        $ext = strtolower($matches[1]) === 'jpeg' ? 'jpg' : strtolower($matches[1]);
        $base64 = substr($dataUrl, strpos($dataUrl, ',') + 1);
        $binary = base64_decode($base64, true);

        if ($binary === false || strlen($binary) === 0) {
            return null;
        }

        $filename = 'galleries/' . Str::random(40) . '.' . $ext;
        $saved = Storage::disk('public')->put($filename, $binary);

        return $saved ? $filename : null;
    }
}