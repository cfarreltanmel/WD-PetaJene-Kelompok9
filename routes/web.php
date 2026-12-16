<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ModeController;
use App\Http\Controllers\SumurController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/mode', ModeController::class)->name('mode.update');

Route::get('/sumur/{id}', [SumurController::class, 'show'])->name('sumur.show');
Route::post('/sumur/{id}/konfirmasi', [SumurController::class, 'konfirmasi'])->name('sumur.konfirmasi');

Route::get('/lapor', [LaporanController::class, 'create'])->name('lapor.create');
Route::post('/lapor', [LaporanController::class, 'store'])->name('lapor.store');

Route::get('/lapor', function () {
    return view('lapor.create', [
        'sources'  => \App\Models\WaterSource::orderBy('name')->get(['id', 'name', 'dusun']),
        'selected' => (int) request('sumber'),
    ]);
})->name('lapor.create');
