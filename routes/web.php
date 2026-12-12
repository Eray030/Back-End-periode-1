<?php

use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\AllergenenOverzichtController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');
    Route::get('/magazijn/{product}/levering', [MagazijnController::class, 'leveringInfo'])->name('magazijn.levering');
    Route::get('/magazijn/{product}/allergenen', [MagazijnController::class, 'allergenenInfo'])->name('magazijn.allergenen');

    Route::get('/allergenen', [AllergenenOverzichtController::class, 'index'])->name('allergenen.index');
    Route::get('/allergenen/{product}/leverancier', [AllergenenOverzichtController::class, 'leverancier'])->name('allergenen.leverancier');

    Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leverancier.index');
    Route::get('/leveranciers/{leverancier}/detail', [LeverancierController::class, 'detail'])->name('leverancier.detail');
    Route::get('/leveranciers/{leverancier}/bewerken', [LeverancierController::class, 'edit'])->name('leverancier.edit');
    Route::put('/leveranciers/{leverancier}', [LeverancierController::class, 'update'])->name('leverancier.update');
    Route::get('/leveranciers/{leverancier}/producten', [LeverancierController::class, 'producten'])->name('leverancier.producten');
    Route::get('/leveranciers/{leverancier}/producten/{product}/levering', [LeverancierController::class, 'createLeveringForm'])->name('leverancier.producten.levering');
    Route::post('/leveranciers/{leverancier}/producten/{product}/levering', [LeverancierController::class, 'storeLevering'])->name('leverancier.producten.levering.store');
});

require __DIR__.'/auth.php';
