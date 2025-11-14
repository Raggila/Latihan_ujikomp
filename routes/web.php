<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login routes
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


// Hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::resource('dashboard', DashboardController::class);
    Route::resource('user', UserController::class);
    Route::resource('jenis', JenisController::class);
    Route::resource('produk', ProdukController::class);
    Route::delete('/jenis/{id}', [JenisController::class, 'destroy'])->name('jenis.destroy');
});
