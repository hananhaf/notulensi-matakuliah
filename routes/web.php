<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\NotulensiController;
use App\Http\Controllers\PedomanJamController;
use App\Http\Controllers\TugasController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Pedoman Jam Kuliah
Route::get('/pedoman-jam', [PedomanJamController::class, 'index'])->name('pedoman-jam');

// Mata Kuliah Routes
Route::resource('mata-kuliah', MataKuliahController::class);

// Jadwal Routes
Route::resource('jadwal', JadwalController::class);

// Notulensi Routes
Route::resource('notulensi', NotulensiController::class);
Route::get('notulensi/{notulensi}/pdf', [NotulensiController::class, 'pdf'])->name('notulensi.pdf');

// Tugas Routes
Route::resource('tugas', TugasController::class)->parameters([
    'tugas' => 'tugas'
]);
Route::patch('tugas/{tugas}/status', [TugasController::class, 'updateStatus'])->name('tugas.update-status');
