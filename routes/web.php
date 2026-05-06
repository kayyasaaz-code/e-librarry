<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardAdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\BorrowingController;

Route::controller(FrontController::class)->group(function() {
    Route::get('/', 'index')->name('welcome');
    Route::get('/detail/{id}', 'detail')->name('book.detail.front');
    Route::post('/borrow/{id}', 'borrow')->name('book.borrow.front');
    Route::get('/all-books', 'allBooks')->name('all.books');
});


// dashboard admin
Route::middleware('auth')->controller(DashboardAdminController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
});

// crud category
Route::middleware('auth')->controller(CategoryController::class)->group(function() {
    Route::get('/categories', 'index')->name('categories');
    Route::post('/categories/store', 'store')->name('categories.store');
    Route::post('/categories/update/{id}', 'store')->name('categories.update');
    Route::delete('/categories/destroy/{id}', 'destroy')->name('categories.destroy');
    
});

// book
Route::middleware('auth')->controller(BookController::class)->group(function() {
    Route::get('/book/index', 'index')->name('admin.book.index');
    Route::get('/book/create', 'create')->name('admin.book.create');
    Route::post('/book/upload', 'upload')->name('admin.book.upload');
    Route::get('/book/detail/{id}', 'detail')->name('admin.book.detail');
    Route::get('/book/edit/{id}', 'edit')->name('admin.book.edit');
    Route::get('/book/update/{id}', 'update')->name('admin.book.update');
    Route::delete('/book/destroy/{id}', 'destroy')->name('admin.book.destroy');   

   
});



Route::middleware('auth')->controller(BorrowingController::class)->group(function() {
   Route::get('/borrowings', 'index')->name('admin.borrowings');
   Route::put('/borrowing/{id}/status', 'updateStatus')->name('admin.borrowing.update');
});


require __DIR__.'/auth.php';