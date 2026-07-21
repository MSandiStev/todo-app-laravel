<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\CategoryController;

// ROUTE HALAMAN AWAL
// Kalau user buka domain utama (misal: localhost:8000/), langsung diarahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// ===================================================
// GUEST ROUTES (hanya bisa diakses jika BELUM login)
// ===================================================
// Middleware 'guest' adalah bawaan Laravel: kalau user SUDAH login lalu
// coba akses /login atau /register, otomatis di-redirect (biasanya ke dashboard)
Route::middleware('guest')->group(function () {

    // Halaman form register (GET = menampilkan form)
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    // Proses submit form register (POST = mengirim data)
    Route::post('/register', [AuthController::class, 'register']);

    // Halaman form login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // Proses submit form login
    Route::post('/login', [AuthController::class, 'login']);
});

// ===================================================
// PROTECTED ROUTES (hanya bisa diakses jika SUDAH login)
// ===================================================
// Middleware 'auth' bawaan Laravel: kalau user BELUM login lalu coba akses
// salah satu route di dalam group ini, otomatis di-redirect ke halaman login
Route::middleware('auth')->group(function () {

    // DASHBOARD
    // Dashboard sekarang menampilkan daftar task, jadi diarahkan ke
    // method index() di TodoController (bukan view kosong lagi kayak awal)
    Route::get('/dashboard', [TodoController::class, 'index'])->name('dashboard');

    // CATEGORY (CRUD LENGKAP)
    // Route::resource otomatis generate 7 route sekaligus tanpa nulis satu-satu:
    // GET    /categories             -> index   (lihat semua kategori)
    // GET    /categories/create      -> create  (form tambah kategori)
    // POST   /categories             -> store   (simpan kategori baru)
    // GET    /categories/{id}        -> show    (detail 1 kategori)
    // GET    /categories/{id}/edit   -> edit    (form edit kategori)
    // PUT    /categories/{id}        -> update  (simpan perubahan)
    // DELETE /categories/{id}        -> destroy (hapus kategori)
    Route::resource('categories', CategoryController::class);

    // LOGOUT
    // Pakai method POST (bukan GET) karena logout mengubah state (session dihapus),
    // best practice-nya action yang mengubah data tidak boleh pakai GET
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // TODO / TASK (CRUD, TAPI TIDAK LENGKAP)
    // Sama seperti categories, resource() generate 7 route otomatis,
    // TAPI kita kecualikan 'index' dan 'show' pakai except([...])
    // Alasannya: fungsi index (lihat semua task) sudah diambil alih oleh /dashboard di atas,
    // jadi tidak perlu route /todos yang isinya sama persis -> menghindari route duplikat/mubazir
    // 'show' juga dikecualikan karena detail 1 task cukup ditampilkan lewat modal/edit,
    // tidak perlu halaman terpisah
    //
    // Route yang TETAP AKTIF setelah except(['index', 'show']):
    // GET    /todos/create      -> create  (form tambah task)
    // POST   /todos             -> store   (simpan task baru)
    // GET    /todos/{id}/edit   -> edit    (form edit task)
    // PUT    /todos/{id}        -> update  (simpan perubahan task)
    // DELETE /todos/{id}        -> destroy (hapus task)
    Route::resource('todos', TodoController::class)->except(['index', 'show']);
});