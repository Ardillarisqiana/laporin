<?php

use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// ========== HALAMAN PUBLIK ==========
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/form', [PengaduanController::class, 'form'])->name('form');
Route::post('/pengaduan/simpan', [PengaduanController::class, 'simpan'])->name('pengaduan.simpan');

Route::get('/status', [CekStatusController::class, 'index'])->name('status');
Route::post('/status/cari', [CekStatusController::class, 'cari'])->name('status.cari');
Route::get('/status/{kode}', [CekStatusController::class, 'hasil'])->name('status.hasil');

// ========== HALAMAN ADMIN (TANPA MIDDLEWARE AUTH) ==========
Route::get('/admin/login', [LoginController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

// Route admin LANGSUNG tanpa middleware auth
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
Route::get('/admin/laporan/{id}', [AdminController::class, 'detailLaporan'])->name('admin.laporan.detail');
Route::post('/admin/laporan/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.laporan.update');