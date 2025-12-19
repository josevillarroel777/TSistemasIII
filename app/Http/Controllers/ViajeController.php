<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Viaje;

class ViajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('viaje.index');
    }

    /* Funcion rescata datos de la DB y la envia al DataTable de la Vista  */
    public function data()
    {
        $viaje = Viaje::select(
            'id'
        )
            ->where('estado', true)
            ->orederby('id','asc')
            ->get();

        return response()->json(['data' => $viaje]); /* respuesta JSON al DataTable en data*/
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
     /* CREAR CONDUCTOR */
    /* La variable $request recoge todos los valores de los inputs del form que mandamos por postgresql (get)*/
    public function store(Request $request)
    {
        // Validación mínima coincidir con el formulario y DB
        $data = $request->validate([
            'fkid_conductor' => 'required|integer',
        ]);
        // Campos adicionales aumentados de manera manual
        $data['estado'] = true; // El modelo ahora maneja el estado automaticamente
        $data['fkid_conductor'] = $request->fkid_conductor; //llave foranea de COnductor

        try {
            /* Creacion del registro */
            $viaje = Viaje::create($data);

            return response()->json([
                'success'  => true,
                'message'  => 'viaje creado correctamente',
                'bus' => $viaje,
            ], 201); /* Estado 201 Recurso Creado */
        } catch (\Exception $e) {

            return response()->json([
                'success'  => false,
                'message'  => 'Error al crear viaje: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    /* EDITAR CONDUCTOR */
    public function show($id)
    {
        $viaje = Viaje::select(
            'id'
        )
            ->where('estado', true)
            ->where('id', $id)
            ->first();

        return response()->json($viaje);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   /* funcion editar conductor */
    public function update(Request $request, $id)
    {
        $request->validate([
            'matricula' => 'required|string|max:30',
            
        ]);

        $viaje = Viaje::findOrFail($id);

        $viaje->matricula = $request->matricula;
        $viaje->marca = $request->marca;
        $viaje->modelo = $request->modelo;
        $viaje->cap_asientos = $request->cap_asientos;
        $viaje->tipo = $request->tipo;

        $viaje->save();

        return response()->json([
            'success' => true,
            'message' => 'viaje actualizado correctamente',
            'data' => $viaje
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    /* ELIMINAR CONDUCTOR */
    public function destroy($id)
    {
        $viaje = Viaje::find($id);

        if ($viaje) {
            $viaje->estado = false; // eliminación lógica
            $viaje->save();
            return response()->json([ /* respuesta que se envia a la vista */
                'success' => true,
                'message' => 'viaje eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'viaje no encontrado'
        ]);
    }
}
