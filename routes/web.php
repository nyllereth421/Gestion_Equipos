<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\JugadorController;
use Illuminate\Support\Facades\Route;
use Illuminate\Types\Relations\Role;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/Equipos/index', [EquipoController::class, 'index']) -> name('Equipos.index');
Route::get('/Equipos/create', [EquipoController::class, 'Create'])-> name('Equipos.create');
Route::post('/Equipos/store', [EquipoController::class, 'store'])->name('Equipos.store');
Route::post('/Equipos/destroy/{id}', [EquipoController::class, 'destroy'])->name('Equipos.destroy');
Route::get('/Equipos/edit/{id}',[EquipoController::class, 'edit'])->name('Equipos.edit');
Route::post('/Equipos/update/{id}',[EquipoController::class, 'update'])->name('Equipos.update');


Route::get('/Jugadores/index', [JugadorController::class, 'index']) -> name('Jugadores.index');
Route::get('/Jugadores/create', [JugadorController::class, 'Create'])-> name('Jugadores.create');
Route::post('/Jugadores/store', [JugadorController::class, 'store'])->name('Jugadores.store');
Route::post('/Jugadores/destroy/{id}', [JugadorController::class,  'destroy'])->name('Jugadores.destroy');
Route::get('/Jugadores/edit/{id}',[JugadorController::class, 'edit'])->name('Jugadores.edit');
Route::post('/Jugadores/update/{id}',[JugadorController::class, 'update'])->name('Jugadores.update');