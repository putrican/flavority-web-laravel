<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('data-category', CategoryController::class);
Route::resource('data-product', ProductController::class);
Route::resource('data-order', ProductController::class);
// Jalur untuk menampilkan form login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');

// Jalur untuk memproses form login saat tombol "Sign In" diklik
Route::post('/login', [LoginController::class, 'login']);

// Jalur untuk logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
