<?php

namespace App\Http\Controllers;

use App\Models\Conductor;
use Illuminate\Http\Request;

class ConductorController extends Controller
{ /* con el comando php artisan make:controller UserController se crea esta carpeta despues del modelo*/
    public function index() {
        /* Conductor selecciona la carp con los campos específicos del modelo Conductor
    Ahora se hace la consulta mediante ajax con el metodo data ya no con blade */
        /* $conductores = Conductor::select('id','dni','nombre','apellido','celular','direccion','correo_electronico')
            ->where('estado',true)
            ->get(); */
        return view('conductor.index');
    }
    /* Creamos el método data() que enviará el mismo query que enviamos inicialmente en index() */
    public function data() {
        $conductores = Conductor::select('id', 'dni', 'nombre', 'apellido', 'celular', 'direccion', 'correo_electronico')
            ->where('estado', true)
            ->get();

        return response()->json(['data' => $conductores]); /* respuesta jason cargando la consulta a var data */
    }

    /* la variable request recoje todos los valores de los inputs del formulario con post */
    public function store(Request $request) {
        // Validación mínima 
        $data = $request->validate([
            'dni' => 'required|string|max:20',
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'celular' => 'nullable|integer',
            'direccion' => 'required|string|max:100',
            'correo_electronico' => 'required|email|max:100',
        ]);
        // Campos adicionales 
        // El modelo ahora maneja el estado automaticamente
        $data['estado'] = true;

        /* $data['categoria_id'] = 1; categoría por defecto (provicional) */ 

        try {
        $conductor = Conductor::create($data);

        return response()->json([
            'success'  => true,
            'message'  => 'Conductor creado',
            'conductor' => $conductor,
        ], 201);
        } catch (\Exception $e) {
            
            return response()->json([
                'success'  => false,
                'message'  => 'Error al crear conductor: ' . $e->getMessage(),
            ], 500);
        }
    }

    /* funcion borrar conductor */
    public function destroy($id) {
        $conductor = Conductor::find($id);
        if ($conductor) {
            $conductor->estado = false; // eliminación lógica
            $conductor->save();
            return response()->json([
                'success' => true,
                'message' => 'Conductor eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Conductor no encontrado'
        ]);
    }

    /* funcion editar conductor */
    public function show($id) {
        $conductor = Conductor::select('id','dni','nombre','apellido','celular','direccion','correo_electronico')
        ->where('estado', true)
        ->where('id', $id)
        ->first();

        return response()->json($conductor);
    }

    /* funcion editar conductor */
    public function update(Request $request, $id) {
        $request->validate([
            'dni' => 'required|string|max:20',
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'celular' => 'nullable|integer',
            'direccion' => 'required|string|max:100',
            'correo_electronico' => 'required|email|max:100', ]);

        $conductor = Conductor::findOrFail($id);

        $conductor->dni = $request->dni;
        $conductor->nombre = $request->nombre;
        $conductor->apellido = $request->apellido;
        $conductor->celular = $request->celular;
        $conductor->direccion = $request->direccion;
        $conductor->correo_electronico = $request->correo_electronico;
        
        $conductor->save();

        return response()->json([
            'success' => true,
            'message' => 'Conductor actualizado correctamente',
            'data' => $conductor ]);
    }
}
