<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'title'   => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:300'],
            'image'   => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $isHero  = $request->boolean('is_hero');
        $isAbout = $request->boolean('is_about');

        if ($isHero) {
            Gallery::where('is_hero', true)->update(['is_hero' => false]);
        }
        if ($isAbout) {
            Gallery::where('is_about', true)->update(['is_about' => false]);
        }

        $data['image']    = $request->file('image')->store('galleries', 'public');
        $data['is_hero']  = $isHero;
        $data['is_about'] = $isAbout;

        Gallery::create($data);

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
            'title'   => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:300'],
            'image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $isHero  = $request->boolean('is_hero');
        $isAbout = $request->boolean('is_about');

        if ($isHero) {
            Gallery::where('id', '!=', $gallery->id)
                ->where('is_hero', true)
                ->update(['is_hero' => false]);
        }
        if ($isAbout) {
            Gallery::where('id', '!=', $gallery->id)
                ->where('is_about', true)
                ->update(['is_about' => false]);
        }

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
            $data['image'] = $request->file('image')->store('galleries', 'public');
        }

        $data['is_hero']  = $isHero;
        $data['is_about'] = $isAbout;
        $gallery->update($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}