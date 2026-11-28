<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Menampilkan landing page sebagai halaman publik utama.
Route::get('/', function () {
    return Inertia::render('LandingPage');
})->name('home');

// Menampilkan dashboard hanya kepada pengguna yang login dan sudah verifikasi email.
Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Mengelompokkan pengelolaan post dan profil agar hanya bisa diakses pengguna login.
Route::middleware('auth')->group(function () {
    // Mendaftarkan rute CRUD post secara otomatis.
    Route::resource('/posts', \App\Http\Controllers\PostController::class);
    // Menampilkan dan memperbarui profil pengguna yang sedang login.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Menghapus akun pengguna melalui rute profil.
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Memuat rute login, registrasi, reset password, dan autentikasi lainnya.
require __DIR__.'/auth.php';
