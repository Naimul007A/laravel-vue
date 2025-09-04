<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::group(["middleware" => ["auth", "verified"]], function () {
    Route::get('dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
    Route::resource('profiles', ProfileController::class);
});

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
