<?php

use App\Http\Controllers\GoldConverterController;
use Illuminate\Support\Facades\Route;

// Rute untuk menampilkan halaman kalkulator saat pertama kali dibuka
Route::get('/', [GoldConverterController::class, 'showConverter'])->name('converter.show');

// Rute untuk memproses data dari form saat tombol "Hitung" diklik
Route::post('/convert', [GoldConverterController::class, 'calculate'])->name('converter.calculate');
Route::post('/convert', [GoldConverterController::class, 'calculate'])->name('converter.calculate');
