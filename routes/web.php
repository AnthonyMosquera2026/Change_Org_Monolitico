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

require __DIR__ . '/auth.php';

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
    Route::get('/prueba/{codigo}', fn($codigo) => abort((int)$codigo))
        ->whereIn('codigo', [403, 404, 419, 500]);
});

Route::middleware('admin')->group(function () {

    // Portada principal del panel (solo se define UNA vez)
    Route::get('admin', [\App\Http\Controllers\Admin\AdminPeticionesController::class, 'index'])->name('admin.home');

    // Peticiones
    Route::controller(\App\Http\Controllers\Admin\AdminPeticionesController::class)->group(function () {
        Route::get('admin/peticiones/index', 'index')->name('admin.peticiones.index');
        Route::get('admin/peticion/add', 'create')->name('admin.peticiones.create');
        Route::post('admin/peticion/add', 'store')->name('admin.peticiones.store');
        Route::get('admin/peticiones/edit/{id}', 'edit')->name('admin.peticiones.edit');
        Route::get('admin/peticiones/{id}', 'show')->name('admin.peticiones.show');
        Route::get('admin/peticiones/cambiarEstado/{id}', 'cambiarEstado')->name('admin.peticiones.cambiarEstado');
        Route::delete('admin/peticiones/{id}', 'delete')->name('admin.peticiones.delete');
        Route::put('admin/peticiones/{id}', 'update')->name('admin.peticiones.update');
        Route::put('admin/peticiones/estado/{id}', 'cambiarEstado')->name('admin.peticiones.estado');
    });

    // Categorías
    Route::controller(\App\Http\Controllers\Admin\AdminCategoriasController::class)->group(function () {
        Route::get('admin/categorias/index', 'index')->name('admin.categorias.index');
        Route::get('admin/categorias/create', 'create')->name('admin.categorias.create');
        Route::post('admin/categorias', 'store')->name('admin.categorias.store');
        Route::get('admin/categorias/edit/{id}', 'edit')->name('admin.categorias.edit');
        Route::put('admin/categorias/update/{id}', 'update')->name('admin.categorias.update');
        Route::delete('admin/categorias/delete/{id}', 'delete')->name('admin.categorias.delete');
    });

    // Users
    Route::controller(\App\Http\Controllers\Admin\AdminUsersController::class)->group(function () {
        Route::get('admin/users/index', 'index')->name('admin.users.index');
        Route::get('admin/users/edit/{id}', 'edit')->name('admin.users.edit');
        Route::put('admin/users/update/{id}', 'update')->name('admin.users.update');
        Route::delete('admin/users/delete/{id}', 'delete')->name('admin.users.delete');
    });

});
