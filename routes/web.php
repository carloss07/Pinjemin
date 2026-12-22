<?php

use App\Http\Controllers\ItemController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/Dashboard', [DashboardController::class, 'index']);

Route::get('/Item', [ItemController::class, 'index'])->name('items.index');
Route::post('/Item', [ItemController::class, 'store'])->name('items.store');
Route::put('/Item/{item}', [ItemController::class, 'update'])->name('items.update');
Route::delete('/Item/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

Route::get('/Pengajuan', function () {
    return view('Pengajuan');
});

Route::get('/Pengajuan', [PeminjamanController::class, 'index'])->name('pengajuan');
Route::resource('peminjaman', PeminjamanController::class);
Route::patch('peminjaman/{peminjaman}/status', [PeminjamanController::class, 'updateStatus'])
    ->name('peminjaman.status');

Route::get('/Pengembalian', function () {
    return view('Pengembalian');
});

Route::get('/Pengembalian', [PengembalianController::class, 'index'])
    ->name('admin.pengembalian');

Route::post('/Pengembalian/update', [PengembalianController::class, 'update'])
    ->name('admin.pengembalian.update');

Route::get('/Pengembalian/foto/{id}/{kind}', [PengembalianController::class, 'photoPreview'])
    ->name('admin.pengembalian.photo');

Route::get('/Laporan', function () {
    return view('Laporan');
});

Route::get('/Laporan', [DataController::class, 'index'])->name('laporan.index');
Route::get('/Laporan/data', [DataController::class, 'data'])->name('laporan.data');

Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'index'])->name('list');
    Route::get('/{laporan}/download', [LaporanController::class, 'download'])->name('download');
    Route::post('/', [LaporanController::class, 'store'])->name('store');
    Route::patch('/{laporan}', [LaporanController::class, 'update'])->name('update');
    Route::delete('/{laporan}', [LaporanController::class, 'destroy'])->name('destroy');
});

Route::get('/Mahasiswa', function () {
    return view('Mahasiswa');
});

Route::get('/Mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::post('/Mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
Route::put('/Mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
Route::delete('/Mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');