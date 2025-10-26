<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Frontend\IndexController::class, 'index'])->name('frontend.index');
Route::get('/articles', [\App\Http\Controllers\Frontend\IndexController::class, 'posts'])->name('frontend.posts');
Route::get('/articles/single', [\App\Http\Controllers\Frontend\IndexController::class, 'single'])->name('frontend.single');
Route::get('/archive', [\App\Http\Controllers\Frontend\IndexController::class, 'archive'])->name('frontend.archive');
Route::get('/about', [\App\Http\Controllers\Frontend\IndexController::class, 'about'])->name('frontend.about');
Route::get('/contacts', [\App\Http\Controllers\Frontend\IndexController::class, 'contact'])->name('frontend.contact');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
