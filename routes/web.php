<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomePageController;

Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('/kategori', [HomePageController::class, 'kategori'])->name('kategori');
Route::get('/kategori/{slug}', [HomePageController::class, 'kategoriDetail'])->name('kategori.detail');