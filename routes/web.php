<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\SuratController as PetugasSuratController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', '/login');
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.attempt');
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard')->name('home');
    Route::get('dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::middleware('admin')->group(function () {
        Route::resource('surat', SuratController::class)->except('show');
        Route::get('surat/{surat}/file', [SuratController::class, 'file'])->name('surat.file');
        Route::get('surat/{surat}/download', [SuratController::class, 'download'])->name('surat.download');
        Route::resource('users', UserController::class)->except('show');
    });
});

Route::middleware(['auth'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::redirect('/', '/petugas/dashboard')->name('home');
    Route::get('dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    Route::middleware('petugas')->group(function () {
        Route::resource('surat', PetugasSuratController::class)->except(['show', 'destroy']);
        Route::get('surat/{surat}/file', [PetugasSuratController::class, 'file'])->name('surat.file');
        Route::get('surat/{surat}/download', [PetugasSuratController::class, 'download'])->name('surat.download');
    });
});
