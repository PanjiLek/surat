<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuratController;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/surat/{jenis}', [SuratController::class, 'index'])->name('surat.index')->whereIn('jenis', ['masuk','keluar']);
    Route::post('/surat/{jenis}', [SuratController::class, 'store'])->name('surat.store')->whereIn('jenis', ['masuk','keluar']);
    Route::get('/surat/{jenis}/{surat}/edit', [SuratController::class, 'edit'])->name('surat.edit')->whereIn('jenis', ['masuk','keluar']);
    Route::put('/surat/{jenis}/{surat}', [SuratController::class, 'update'])->name('surat.update')->whereIn('jenis', ['masuk','keluar']);
    Route::get('/surat/{jenis}/{surat}', [SuratController::class, 'show'])->name('surat.show')->whereIn('jenis', ['masuk','keluar']);
    Route::get('/surat/{jenis}/{surat}/print', [SuratController::class, 'print'])->name('surat.print')->whereIn('jenis', ['masuk','keluar']);
    Route::delete('/surat/{jenis}/{surat}', [SuratController::class, 'destroy'])->name('surat.destroy')->whereIn('jenis', ['masuk','keluar']);
});
