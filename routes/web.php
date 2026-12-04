<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminScholarshipController;

Route::get('/', [ScholarshipController::class, 'home'])->name('home');

Route::get('/beasiswa', [ScholarshipController::class, 'index'])->name('scholarships.index');

Route::get('/beasiswa/{id}', [ScholarshipController::class, 'show'])->name('scholarships.show');

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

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

Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/beasiswa/create', [AdminScholarshipController::class, 'create'])
            ->name('scholarships.create');

        Route::post('/beasiswa', [AdminScholarshipController::class, 'store'])
            ->name('scholarships.store');

        Route::get('/beasiswa/{id}/edit', [AdminScholarshipController::class, 'edit'])
            ->name('scholarships.edit');

        Route::put('/beasiswa/{id}', [AdminScholarshipController::class, 'update'])
            ->name('scholarships.update');

        Route::delete('/beasiswa/{id}', [AdminScholarshipController::class, 'destroy'])
            ->name('scholarships.destroy');
    });

require __DIR__.'/auth.php';