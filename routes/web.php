<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes (harus login)
Route::middleware('auth')->group(function () {
    // Dashboard sekarang ngambil data dari TodoController fungsi index
    Route::get('/dashboard', [TodoController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class);
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Route CRUD Todo lu tetep di sini
    // index & show dikecualikan karena halaman utama Todo udah pindah ke dashboard
    Route::resource('todos', TodoController::class)->except(['index', 'show']);
});