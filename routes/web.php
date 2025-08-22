<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\JugadorController;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Route;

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
