<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;

// 🔓 Public Routes
Route::post('/login', [AuthController::class, 'login']);
Route::get('/books', [BookController::class, 'index']);
Route::get('/genres', [GenreController::class, 'index']);               // Read All
Route::get('/genres/{genre}', [GenreController::class, 'show']);        // Show
Route::get('/authors', [AuthorController::class, 'index']);             // Read All
Route::get('/authors/{author}', [AuthorController::class, 'show']);     // Show

// 🔐 Authenticated User Routes
Route::middleware('auth:api')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Transactions (read & create)
    Route::apiResource('/transactions', TransactionController::class)->only(['index', 'store', 'show']);
});

// 🛡️ Admin-Only Routes
Route::middleware(['auth:api', 'role:admin'])->group(function () {
    // Genres (create, update, delete)
    Route::post('/genres', [GenreController::class, 'store']);
    Route::put('/genres/{genre}', [GenreController::class, 'update']);
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy']);

    // Authors (create, update, delete)
    Route::post('/authors', [AuthorController::class, 'store']);
    Route::put('/authors/{author}', [AuthorController::class, 'update']);
    Route::delete('/authors/{author}', [AuthorController::class, 'destroy']);

    // Books (create, update, delete)
    Route::apiResource('/books', BookController::class)->only(['store', 'update', 'destroy']);

    // Transactions (update, delete)
    Route::apiResource('/transactions', TransactionController::class)->only(['update', 'destroy']);
});