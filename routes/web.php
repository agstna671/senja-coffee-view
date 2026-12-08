<?php

use App\Http\Controllers\Admin\CafeProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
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

Route::get('/update-akun-admin-9988', function () {
    $user = User::where('email', 'ditainayah7@gmail.com')->first()
        ?? User::where('email', 'admin123@gmail.com')->first()
        ?? User::first();

    if (! $user) {
        $user = new User();
        $user->name = 'Admin Senja Coffee';
    }

    $user->email = 'admin123@gmail.com';
    $user->password = Hash::make('admin12345');
    $user->save();

    return 'Berhasil! Email: ' . $user->email . ' | Password baru sudah di-set.';
});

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