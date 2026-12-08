<?php

use App\Http\Controllers\Admin\CafeProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Halaman publik
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/galeri', [PageController::class, 'gallery'])->name('gallery');

// Halaman privat (login)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Panel admin (login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('menus', MenuController::class)->except('show');
    Route::resource('galleries', GalleryController::class)->except('show');

    Route::get('cafe', [CafeProfileController::class, 'edit'])->name('cafe.edit');
    Route::put('cafe', [CafeProfileController::class, 'update'])->name('cafe.update');
});

// Akses file dari disk public secara langsung jika symlink storage di server bermasalah
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');

    if (str_contains($cleanPath, '..') || ! Storage::disk('public')->exists($cleanPath)) {
        abort(404);
    }

    $fullPath = Storage::disk('public')->path($cleanPath);
    $mimeType = Storage::disk('public')->mimeType($cleanPath) ?: 'application/octet-stream';

    return response()->file($fullPath, [
        'Content-Type'  => $mimeType,
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*');

require __DIR__.'/auth.php';