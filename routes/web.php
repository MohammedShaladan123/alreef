<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminContentItemController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'show'])->name('site');
Route::get('/site/style.css', [SiteController::class, 'style'])->name('site.style');
Route::get('/site/script.js', [SiteController::class, 'script'])->name('site.script');

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::put('/content', [AdminController::class, 'updateContent'])->name('content.update');
    Route::put('/credentials', [AdminController::class, 'updateCredentials'])->name('credentials.update');
    Route::post('/media', [AdminController::class, 'upload'])->name('media.upload');
    Route::delete('/media/{media}', [AdminController::class, 'destroyMedia'])->name('media.destroy');
    Route::get('/content/{section}', [AdminContentItemController::class, 'index'])->name('items.index');
    Route::get('/content/{section}/create', [AdminContentItemController::class, 'create'])->name('items.create');
    Route::post('/content/{section}', [AdminContentItemController::class, 'store'])->name('items.store');
    Route::get('/content/{section}/{item}/edit', [AdminContentItemController::class, 'edit'])->name('items.edit');
    Route::put('/content/{section}/{item}', [AdminContentItemController::class, 'update'])->name('items.update');
    Route::delete('/content/{section}/{item}', [AdminContentItemController::class, 'destroy'])->name('items.destroy');
});
