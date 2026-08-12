<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/rekap', [PageController::class, 'rekap'])->name('rekap');
Route::get('/user', [PageController::class, 'user'])->name('user');
Route::get('/stats', [PageController::class, 'stats'])->name('stats');
Route::get('/detail-perumahan', [PageController::class, 'detailPerumahan'])->name('detail.perumahan');
Route::get('/detail-grafik', [PageController::class, 'detailGrafik'])->name('detail.grafik');
