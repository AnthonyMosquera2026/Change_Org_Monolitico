<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\PeticioneController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/users/firmas', [UserController::class, 'peticionesFirmadas'])->middleware('auth');

Route::controller(PeticioneController::class)->group(function () {

    // Públicas
    Route::get('peticiones/index', 'index')->name('peticiones.index');
    Route::get('peticiones/{id}', 'show')->name('peticiones.show');

    // Solo usuarios logueados
    Route::middleware('auth')->group(function () {
        Route::get('mispeticiones', 'listMine')->name('peticiones.mine');
        Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas');

        Route::get('peticion/add', 'create')->name('peticiones.create');
        Route::post('peticion', 'store')->name('peticiones.store');

        Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');



        Route::get('peticiones/edit/{id}', 'edit')->name('peticiones.edit');
        Route::put('peticiones/{id}', 'update')->name('peticiones.update');
        Route::delete('peticiones/{id}', 'delete')->name('peticiones.delete');
    });
    Route::get('/prueba/{codigo}', fn ($codigo) => abort((int) $codigo))
        ->whereIn('codigo', [403, 404, 419, 500]);
});
