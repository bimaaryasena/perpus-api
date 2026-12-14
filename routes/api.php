<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanControler;

Route::apiResource('buku', BukuController::class);
Route::post('/buku/arsipkan-lama', [BukuController::class, 'arsipkanBukulama']);
Route::post('/peminjaman', [PeminjamanControler::class, 'store']);

