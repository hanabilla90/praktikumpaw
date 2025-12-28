<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/**
 * ADMIN ONLY
 * (STRUKTURNYA SAMA PERSIS DENGAN GAMBAR DOSEN)
 */
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/products', function () {
        return view('products.index');
    })->name('products.index');

});

require __DIR__.'/auth.php';
