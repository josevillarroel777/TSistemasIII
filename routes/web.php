<?php

use App\Http\Controllers\BusController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\HolaMundoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('welcome');});

Auth::routes();
/* despues de crear la vista se coloca la ruta */

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/* usa el controlador HolaMundoController para ejecutar la funcion mostrar_hola_mundo en donde retorna de la views hola_mundo.index */
Route::get('/hola_mundo', [HolaMundoController::class, 'mostrar_hola_mundo'])->name('hola_mundo');

Route::get('/usuario', [UserController::class, 'index'])->name('usuario.index');

/* CONDUCTOR */
Route::get('/conductor', [ConductorController::class, 'index'])->name('conductor.index');
Route::get('/conductor/data', [ConductorController::class, 'data'])->name('conductor.data'); /* este nombre lo llama el datatable */
Route::post('/conductor', [ConductorController::class, 'store'])->name('conductor.store'); /*  ruta para crear un nuevo registro en la bd */
Route::get('/conductor/show/{id}', [ConductorController::class, 'show'])->name('conductor.show'); /* ruta para obtener un conductor */
// cambio post del update por put
Route::put('/conductor/{id}', [ConductorController::class, 'update'])->name('conductor.update'); /* ruta para actualizar un conductor */
// cambio post del destroy por delet
Route::post('/conductor/destroy/{id}', [ConductorController::class, 'destroy'])->name('conductor.destroy'); /* ruta para eliminar un conductor */

/* BUSES */
Route::get('/bus', [BusController::class, 'index'])->name('bus.index');
Route::get('/bus/data', [BusController::class, 'data'])->name('bus.data'); /* este nombre lo llama el datatable */
Route::post('/bus', [BusController::class, 'store'])->name('bus.store'); /*  ruta para crear un nuevo registro en la bd */
Route::get('/bus/show/{id}', [BusController::class, 'show'])->name('bus.show'); /* ruta para obtener un conductor */
// cambio post del update por put
Route::put('/bus/{id}', [BusController::class, 'update'])->name('bus.update'); /* ruta para actualizar un conductor */
// cambio post del destroy por delet
Route::post('/bus/destroy/{id}', [BusController::class, 'destroy'])->name('bus.destroy'); /* ruta para eliminar un conductor */
