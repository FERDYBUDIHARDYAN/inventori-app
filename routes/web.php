<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::middleware('can:isAdmin')->group(function () {
        Route::resource('users', AdminUserController::class);
    });
});

Route::get('/', function () {
    return view('welcome'); // landing page publik
});

require __DIR__.'/auth.php'; // Breeze auth routes

Route::middleware('auth')->group(function () {
    // profil user default breeze: edit profile
    Route::get('/dashboard', function () {
        return redirect()->route('barang.index');
    })->name('dashboard');

    Route::resource('barang', BarangController::class);
});

// ✅ tambahkan baris ini di akhir
require __DIR__.'/profile.php';