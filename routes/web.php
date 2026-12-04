<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\FavoriteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ScholarshipController::class, 'home'])->name('home');

Route::get('/beasiswa', [ScholarshipController::class, 'index'])->name('scholarships.index');

Route::get('/beasiswa/{id}', [ScholarshipController::class, 'show'])->name('scholarships.show');

Route::get('/dashboard', function () {
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');

    Route::post('/favorit/{id}', [FavoriteController::class, 'store'])->name('favorites.store');

    Route::delete('/favorit/{id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

require __DIR__.'/auth.php';