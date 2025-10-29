<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('authors', AuthorController::class);
Route::apiResource('genres', GenreController::class);

// Cuman user yang sudah login bisa create, update dan destroy
Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);
});

// Cuman admin yang bisa akses tambah dan hapus data
Route::middleware(['auth:api'])->group(function () {
    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);
    });
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');

Route::apiResource('/transactions', TransactionController::class);

Route::middleware(['auth:api'])->group(function () {
    Route::apiResource('/transactions', TransactionController::class)->only(['index', 'store', 'show']);
});

Route::middleware(['auth:api'])->group(function () {
    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('/transactions', TransactionController::class)->only(['update', 'destroy']);
    });
});


// =============================================================
// ✅ Tambahan baru sesuai instruksi (Author & Genre)
// =============================================================

// --- Public routes (tanpa login) untuk Author & Genre ---
Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{author}', [AuthorController::class, 'show']);
Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre}', [GenreController::class, 'show']);

// --- Hanya admin yang boleh create, update, dan destroy ---
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::apiResource('/authors', AuthorController::class)->only(['store', 'update', 'destroy']);
    Route::apiResource('/genres', GenreController::class)->only(['store', 'update', 'destroy']);
});


// =============================================================
// ✅ Routing Transaksi sesuai instruksi terbaru
// =============================================================

// CUSTOMER (harus login)
Route::middleware(['auth:api', 'role:customer'])->group(function () {
    Route::apiResource('/transactions', TransactionController::class)->only(['store', 'update', 'show']);
});

// ADMIN
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::apiResource('/transactions', TransactionController::class)->only(['index', 'destroy']);
});
