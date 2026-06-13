<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah seluruh route halaman publik pengunjung didefinisikan.
| Pastikan semua kodingan berada di bawah tag pembuka php di atas!
|
*/

// 1. Alur Route Halaman Beranda Pengunjung (Akses tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('blog.index');

// 2. Alur Route Filter Artikel berdasarkan Kategori
Route::get('/kategori/{id}', [HomeController::class, 'kategori'])->name('blog.kategori');

// 3. Alur Route Detail Isi Artikel Lengkap
Route::get('/artikel/{id}', [HomeController::class, 'detail'])->name('blog.detail');