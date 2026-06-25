<?php

use Illuminate\Http\Request;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();

Route::get('/books', [BookController::class, 'index']); // Get all books
Route::get('/books/search', [GoogleBooksController::class, 'search']);
Route::post('/books', [BookController::class, 'store']); // Create a new book
Route::get('/books/{id}', [BookController::class, 'show']); // Get a specific book
Route::put('/books/{id}', [BookController::class, 'update']); // Update a specific book
Route::delete('/books/{id}', [BookController::class, 'destroy']); // Delete a specific book

// Get all reviews for a specific book
Route::get('/books/{book_id}/reviews', [ReviewController::class, 'index']);
// Create a new review for a book
Route::post('/reviews', [ReviewController::class, 'store']);


});


