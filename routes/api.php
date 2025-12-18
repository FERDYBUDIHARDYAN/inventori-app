<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Semua route di file ini otomatis:
| - Prefix: /api
| - Middleware: api
| - Response: JSON
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| PUBLIC API (Tanpa Auth)
|--------------------------------------------------------------------------
*/

// Login API
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED API (Dengan Auth)
|--------------------------------------------------------------------------
| (Auth token bisa ditambahkan belakangan)
*/

Route::middleware([])->group(function () {

    // CRUD Barang (Tugas Wajib)
    Route::apiResource('barang', BarangController::class)
        ->only(['index', 'store', 'destroy']);
});
