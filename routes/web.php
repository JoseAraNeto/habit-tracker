<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RegistrerController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'index'])->name('site.index');

Route::get('/login', [LoginController::class, 'index'])->name('site.login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('auth.login');

Route::get('/register', [RegistrerController::class, 'index'])->name('site.register');
Route::post('/register', [RegistrerController::class, 'store'])->name('auth.register');

#Route::get('/dashboard', [SiteController::class, 'dashboard'])->middleware('auth')->name('site.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SiteController::class, 'dashboard'])->name('site.dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('auth.logout');
});
