<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowRecordController;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Explicit routes for navbar access
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/borrows', [BorrowRecordController::class, 'index'])->name('borrows.index');

// Resource routes for CRUD operations
Route::resource('books', BookController::class);
Route::resource('authors', AuthorController::class);
Route::resource('categories', CategoryController::class);
Route::resource('borrows', BorrowRecordController::class);
