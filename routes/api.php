<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/tampil', [ProductController::class, 'tampil'])->name('api.tampil');
Route::post('/simpan', [ProductController::class, 'simpan'])->name('api.simpan');
Route::post('/hapus', [ProductController::class, 'hapus'])->name('api.hapus');
Route::post('/import-csv', [ProductController::class, 'importCsv'])->name('api.import_csv');

Route::get('/kategori', [CategoryController::class, 'tampil'])->name('api.kategori.tampil');
Route::post('/kategori/simpan', [CategoryController::class, 'simpan'])->name('api.kategori.simpan');
Route::post('/kategori/hapus', [CategoryController::class, 'hapus'])->name('api.kategori.hapus');
