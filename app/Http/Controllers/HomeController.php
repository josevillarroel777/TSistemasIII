<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pasajero;

class HomeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Traemos solo los productos activos (estado = true) 
        $pasajeros = Pasajero::where('estado', true)
        ->get(); 
        // Opcional: también puedes traer conteos rápidos para mostrar en tarjetas 
        $totalPasajeros = $pasajeros->count(); 
        $stockTotal = $pasajeros->sum('cantidad_stock');
         // Enviamos todo a la vista
        return view('home', compact( 'pasajeros', 'totalPasajeros', 'stockTotal', ));
    }
}
