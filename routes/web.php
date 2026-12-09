<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeverancierController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/allergenen', [AllergeenController::class, 'index'])
        ->name('allergenen.index');

    Route::get('/allergenen/product/{product}/leverancier', [AllergeenController::class, 'leverancier'])
        ->whereNumber('product')
        ->name('allergenen.leverancier');

    Route::get('/leveranciers', [LeverancierController::class, 'index'])
        ->name('leveranciers.index');

    Route::get('/leveranciers/{leverancier}', [LeverancierController::class, 'show'])
        ->whereNumber('leverancier')
        ->name('leveranciers.show');

    Route::get('/leveranciers/{leverancier}/wijzig', [LeverancierController::class, 'edit'])
        ->whereNumber('leverancier')
        ->name('leveranciers.edit');

    Route::post('/leveranciers/{leverancier}/wijzig', [LeverancierController::class, 'update'])
        ->whereNumber('leverancier')
        ->name('leveranciers.update');

    Route::get('/leveranciers/{leverancier}/melding', [LeverancierController::class, 'melding'])
        ->whereNumber('leverancier')
        ->name('leveranciers.melding');
});
