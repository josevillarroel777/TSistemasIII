<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HolaMundoController extends Controller
{
    public function mostrar_hola_mundo(){
        $mensaje = "Este es un mensaje de la funcion mostrar_hola_mundo";
        $usuario = 'jose random';
    /* el compact añade variables a mostrar */
        return view('hola_mundo.index',
            compact(
                'mensaje',
                'usuario',)
        );
    }
}
