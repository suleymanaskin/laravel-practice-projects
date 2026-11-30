<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
use App\Http\Controllers\BladeDemoController;

Route::get('/not', [BladeDemoController::class, 'not']);
Route::get('/ogrenci', [BladeDemoController::class, 'ogrenci']);
Route::get('/profil-durum', [BladeDemoController::class, 'profilDurum']);
Route::get('/rol', [BladeDemoController::class, 'rol']);
Route::get('/dersler', [BladeDemoController::class, 'dersler']);
Route::get('/ogrenciler', [BladeDemoController::class, 'ogrenciler']);

require __DIR__.'/auth.php';
