<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;

use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;

class PasajeroController extends Controller
{
    public function index()
    {
         return view('pasajero.index');
    }

    /* Creamos el método data() que enviará el mismo query que enviamos inicialmente en index() */
    public function data() {
        $pasajero = Pasajero::select('id','dni','nombre','apellido','celular','correo_electronico','fecha_nacimiento')
            ->where('estado', true)
            ->orderby('id', 'asc')
            ->get();

        return response()->json(['data' => $pasajero]); /* respuesta jason cargando la consulta a var data */
    }

    public function pdf() {
        $pasajeros = Pasajero::select(
            'id',
            'dni',
            'nombre',
            'apellido',
            'celular',
            'correo_electronico',
            'fecha_nacimiento'
        )
        ->where('estado', true) // Postgres prefiere boolean true
        ->orderBy('id', 'desc')
        ->get();
            $pdf = Pdf::loadView('reportes.pasajero', compact('pasajeros'));
            $pdf->setPaper('letter', 'portrait');
            return $pdf->download('lista-pasajero-'.now()->format('d-m-Y').'.pdf');
        }

    /* la variable request recoje todos los valores de los inputs del formulario con post */
    public function store(Request $request) {
        try {
        // Validación mínima 
         $request->validate([
            'ci_pasajero' => 'required|string|max:20',
            'nombre_pasajero' => 'required|string|max:50',
            'apellido_pasajero' => 'required|string|max:50',
            'celular_pasajero' => 'nullable|integer',
            'correo_pasajero' => 'required|email|max:100',
            'nacimiento' => 'required'
        ]);

        
        // Mapeamos manualmente para que coincida con la DB
        $pasajero = Pasajero::create([
            'dni' => $request-> ci_pasajero,
            'nombre'      => $request->nombre_pasajero,
            'apellido'    => $request->apellido_pasajero, // Cambiado de nombre_terminal a nombre
            'celular'    => $request->celular_pasajero,
            'correo_electronico'   => $request->correo_pasajero,
            'fecha_nacimiento'     => $request->nacimiento,
            'estado'       => true,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'pasajero creada correctamente',
            'pasajero' => $pasajero,
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'success'  => false,
            'message'  => 'Error al crear pasajero: ' . $e->getMessage(),
        ], 500);
    }
    }

        /* funcion editar pasajero */
    public function show($id) {
        $pasajero = Pasajero::select('id','dni','nombre','apellido','celular','correo_electronico','fecha_nacimiento')
        ->where('estado', true)
        ->where('id', $id)
        ->first();

        return response()->json($pasajero);
    }

    /* funcion editar pasajero */
    public function update(Request $request, $id) { //recibe el valor del id del form del campo con nombre pasajero_id
        $request->validate([
            'ci_pasajero' => 'required|string|max:20',
            'nombre_pasajero' => 'required|string|max:50',
            'apellido_pasajero' => 'required|string|max:50',
            'celular_pasajero' => 'nullable|integer',
            'correo_pasajero' => 'required|email|max:100',
            'nacimiento' => 'required' ]);

        $pasajero = Pasajero::findOrFail($id);

        $pasajero->dni = $request->ci_pasajero;
        $pasajero->nombre = $request->nombre_pasajero;
        $pasajero->apellido = $request->apellido_pasajero;
        $pasajero->celular = $request->celular_pasajero;
        $pasajero->correo_electronico = $request->correo_pasajero;
        $pasajero->fecha_nacimiento = $request->nacimiento;
        
        $pasajero->save();

        return response()->json([
            'success' => true,
            'message' => 'pasajero actualizado correctamente',
            'data' => $pasajero ]);
    }

     /* ELIMINAR PASAJERO */
    public function destroy($id) {
        $pasajero = Pasajero::find($id);
        if ($pasajero) {
            $pasajero->estado = false; // eliminación lógica
            $pasajero->save();
            return response()->json([
                'success' => true,
                'message' => 'pasajero eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'pasajero no encontrado'
        ]);
    }
}
