<?php

use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

Route::get('/pengaduan', [PengaduanController::class, 'apiIndex']);
Route::get('/pengaduan/{id}', [PengaduanController::class, 'apiShow']);
Route::put('/pengaduan/{id}/status', [PengaduanController::class, 'apiUpdateStatus']);