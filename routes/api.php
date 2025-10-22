<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});


Route::get('/books', [BookController::class, 'index']);


Route::get('/genres', [GenreController::class, 'index']);       // Read All
Route::get('/genres/{genre}', [GenreController::class, 'show']); // Show


Route::get('/authors', [AuthorController::class, 'index']);       // Read All
Route::get('/authors/{author}', [AuthorController::class, 'show']); // Show


Route::middleware(['auth:api', 'role:admin'])->group(function () {
    // Genre
    Route::post('/genres', [GenreController::class, 'store']);    // Create
    Route::put('/genres/{genre}', [GenreController::class, 'update']); // Update
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy']); // Destroy

    // Author
    Route::post('/authors', [AuthorController::class, 'store']);    // Create
    Route::put('/authors/{author}', [AuthorController::class, 'update']); // Update
    Route::delete('/authors/{author}', [AuthorController::class, 'destroy']); // Destroy
});