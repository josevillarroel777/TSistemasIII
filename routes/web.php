<?php

use App\Http\Controllers\BusController;
use App\Http\Controllers\ConductorController;
use App\Http\Controllers\HolaMundoController;
use App\Http\Controllers\PasajeroController;
use App\Http\Controllers\BoletoController;
use App\Http\Controllers\TerminalController;
use App\Http\Controllers\ViajeController;

use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {return view('welcome');});

Auth::routes();
/* despues de crear la vista se coloca la ruta */
//url-controlador-ruta
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home'); //ruta Dashboard

/* usa el controlador HolaMundoController para ejecutar la funcion mostrar_hola_mundo en donde retorna de la views hola_mundo.index */
Route::get('/hola_mundo', [HolaMundoController::class, 'mostrar_hola_mundo'])->name('hola_mundo');
/* el controlador usuario muestra a los usuarios registrados aun no esta en el sidebar */
Route::get('/usuario', [UserController::class, 'index'])->name('usuario.index');

Route::middleware('conductor')->group(function () {
/* CONDUCTORES */
Route::get('/conductor', [ConductorController::class, 'index'])->name('conductor.index');
Route::get('/conductor/data', [ConductorController::class, 'data'])->name('conductor.data'); /* este nombre lo llama el datatable */
Route::post('/conductor', [ConductorController::class, 'store'])->name('conductor.store'); /*  ruta para crear un nuevo registro en la bd */
Route::get('/conductor/show/{id}', [ConductorController::class, 'show'])->name('conductor.show'); /* ruta para obtener un conductor El show se usa para enviar un elemento */
// cambio post del update por put
Route::put('/conductor/{id}', [ConductorController::class, 'update'])->name('conductor.update'); /* ruta para actualizar un conductor */
// cambio post del destroy por delet
Route::post('/conductor/destroy/{id}', [ConductorController::class, 'destroy'])->name('conductor.destroy'); /* ruta para eliminar un conductor */
});

/* BUSES */
Route::get('/bus', [BusController::class, 'index'])->name('bus.index');
Route::get('/bus/data', [BusController::class, 'data'])->name('bus.data'); /* Ruta que rescata datos envia al datatable */
Route::post('/bus', [BusController::class, 'store'])->name('bus.store'); /*  Ruta para crear un nuevo registro con la Modal */
Route::get('/bus/show/{id}', [BusController::class, 'show'])->name('bus.show'); /* ruta para obtener un conductor */
// cambio post del update por put Si se enviara varios campos {id} se usa el post Envio id de la vista al controlador
Route::put('/bus/{id}', [BusController::class, 'update'])->name('bus.update'); /* ruta para actualizar un conductor */
// cambio post del destroy por delet
Route::post('/bus/destroy/{id}', [BusController::class, 'destroy'])->name('bus.destroy'); /* ruta para eliminar un conductor */

Route::middleware('pasajero')->group(function () {
/* PASAJEROS */
Route::get('/pasajero', [PasajeroController::class, 'index'])->name('pasajero.index');
Route::get('/pasajero/data', [PasajeroController::class, 'data'])->name('pasajero.data');
Route::post('/pasajero', [PasajeroController::class, 'store'])->name('pasajero.store');
Route::get('/pasajero/show/{id}', [PasajeroController::class, 'show'])->name('pasajero.show');
Route::put('/pasajero/{id}', [PasajeroController::class, 'update'])->name('pasajero.update');
Route::post('/pasajero/destroy/{id}', [PasajeroController::class, 'destroy'])->name('pasajero.destroy');

Route::get('/pasajero/pdf', [PasajeroController::class, 'pdf'])->name('pasajero.pdf');
});

/* TERMINALES */
Route::get('/terminal', [TerminalController::class, 'index'])->name('terminal.index');
Route::get('/terminal/data', [TerminalController::class, 'data'])->name('terminal.data');
Route::post('/terminal', [TerminalController::class, 'store'])->name('terminal.store');
Route::get('/terminal/show/{id}', [TerminalController::class, 'show'])->name('terminal.show');
Route::put('/terminal/{id}', [TerminalController::class, 'update'])->name('terminal.update');
Route::post('/terminal/destroy/{id}', [TerminalController::class, 'destroy'])->name('terminal.destroy');

/* VIAJES */
Route::get('/viaje', [ViajeController::class, 'index'])->name('viaje.index');
Route::get('/viaje/data', [ViajeController::class, 'data'])->name('viaje.data');
Route::post('/viaje', [ViajeController::class, 'store'])->name('viaje.store');
Route::get('/viaje/show/{id}', [ViajeController::class, 'show'])->name('viaje.show');
Route::put('/viaje/{id}', [ViajeController::class, 'update'])->name('viaje.update');
Route::post('/viaje/destroy/{id}', [ViajeController::class, 'destroy'])->name('viaje.destroy');

/* BOLETOS */
Route::get('/boleto', [BoletoController::class, 'index'])->name('boleto.index');
Route::get('/boleto/data', [BoletoController::class, 'data'])->name('boleto.data');
Route::post('boleto', [BoletoController::class, 'store'])->name('boleto.store');
Route::get('/boleto/show/{id}', [BoletoController::class, 'show'])->name('boleto.show');
Route::put('/boleto/{id}', [BoletoController::class, 'update'])->name('boleto.update');
Route::post('/boleto/destroy/{id}', [BoletoController::class, 'destroy'])->name('boleto.destroy');


/* RUTAS PARA EL PROBLEMA DE BUSES Y CONDUCTOR*/
// Para obtener conductores disponibles (sin bus asignado)
Route::get('/conductores/disponibles', [BusController::class, 'getConductoresDisponibles'])->name('conductores.disponibles');

// Rutas REST para buses
Route::resource('bus', BusController::class);
Route::post('/bus/{id}', [BusController::class, 'update']);
Route::delete('/bus/{id}', [BusController::class, 'destroy']);

//RUTAS PARA Caso A: Conductor nuevo + Bus existente sin conductor y Caso B: Conductor nuevo + Bus nuevo (del conductor)
Route::post('/bus', [BusController::class, 'store'])->name('bus.store');
Route::get('/buses/disponibles', [BusController::class, 'getBusesDisponibles'])->name('buses.disponibles');
