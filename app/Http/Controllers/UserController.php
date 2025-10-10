<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{ /* con el comando php artisan make:controller UserController se crea esta carpeta despues del modelo*/
    public function index(){
    /* User selecciona la carp con los campos específicos del modelo User (en lugar de traer toda la fila de la bd) mejora el rendimiento si hay muchos campos que no se usaran. */
        $usuarios = User::select('id','name','email')->get(); /* el get obtiene los datos */
        return view ('usuario.index', compact('usuarios'));
    }
}
