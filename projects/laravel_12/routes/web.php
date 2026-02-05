<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class , 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class , 'login'])->name('login.post');
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class , 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class , 'logout'])->name('logout');

    // Product routes
    Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [\App\Http\Controllers\ProductController::class , 'index'])->name('index');
            Route::get('/list', [\App\Http\Controllers\ProductController::class , 'getProducts'])->name('list');
            Route::get('/search', [\App\Http\Controllers\ProductController::class , 'search'])->name('search');
            Route::get('/{id}', [\App\Http\Controllers\ProductController::class , 'show'])->name('show');
            Route::post('/', [\App\Http\Controllers\ProductController::class , 'store'])->name('store');
            Route::put('/{id}', [\App\Http\Controllers\ProductController::class , 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\ProductController::class , 'destroy'])->name('destroy');
        }
        );
    });