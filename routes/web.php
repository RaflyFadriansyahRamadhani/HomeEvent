<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AcaraController as AdminAcaraController;
use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/category', [CategoryController::class, 'index'])->name('category');
Route::get('/event/{acara}', [EventController::class, 'show'])->name('event.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{artikel}', [ArticleController::class, 'show'])->name('artikel.show');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/bookmark/{acara}', [BookmarkController::class, 'toggle'])->name('bookmark.toggle');
    Route::get('/bookmark', [BookmarkController::class, 'index'])->name('bookmark.index');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('acara', AdminAcaraController::class)->except(['show']);
    Route::post('acara/{acara}/status', [AdminAcaraController::class, 'status'])->name('acara.status');
    Route::resource('artikel', AdminArtikelController::class)->except(['show']);
    Route::resource('kategori', AdminKategoriController::class)->except(['show']);
});
