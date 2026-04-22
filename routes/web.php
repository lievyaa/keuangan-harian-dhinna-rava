<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;

// Redirect halaman awal ke transaksi
Route::get('/', function () {
    return redirect('/transaksi');
});

// Menampilkan data
Route::get('/transaksi', [TransaksiController::class, 'index']);

// Form tambah
Route::get('/transaksi/create', [TransaksiController::class, 'create']);

// Simpan data
Route::post('/transaksi', [TransaksiController::class, 'store']);

// (Opsional - kalau nanti pakai edit)
Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit']);
Route::put('/transaksi/{id}', [TransaksiController::class, 'update']);