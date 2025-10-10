<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index(){
       return view('bus.index');
    }

    public function data() {
        $buses = Bus::select(
            'id',
            'matricula',
            'marca',
            'modelo',
            'cap_asientos',
            'tipo')
            ->where('estado', true)
            ->get();

        return response()->json(['data' => $buses]); /* respuesta jason cargando la consulta a var data */
    }

    public function store(Request $request) {
        // Validación mínima 
        $data = $request->validate([
            'matricula' => 'required|string|max:30',
            'marca' => 'nullable|string|max:30',
            'modelo' => 'nullable|string|max:30',
            'cap_asientos' => 'required|integer',
            'tipo' => 'nullable|string|max:30',
        ]);
        // Campos adicionales 
        // El modelo ahora maneja el estado automaticamente
        $data['estado'] = true;

        /* $data['categoria_id'] = 1; categoría por defecto (provicional) */ 

        try {
        $buses = Bus::create($data);

        return response()->json([
            'success'  => true,
            'message'  => 'Bus creado',
            'bus' => $buses,
        ], 201);
        } catch (\Exception $e) {
            
            return response()->json([
                'success'  => false,
                'message'  => 'Error al crear bus: ' . $e->getMessage(),
            ], 500);
        }
    }

    /* funcion borrar conductor */
    public function destroy($id) {
        $buses = Bus::find($id);
        if ($buses) {
            $buses->estado = false; // eliminación lógica
            $buses->save();
            return response()->json([
                'success' => true,
                'message' => 'Bus eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Bus no encontrado'
        ]);
    }

    /* funcion editar conductor */
    public function show($id) {
        $buses = Bus::select(
        'id',
            'matricula',
            'marca',
            'modelo',
            'cap_asientos',
            'tipo')
        ->where('estado', true)
        ->where('id', $id)
        ->first();

        return response()->json($buses);
    }

     /* funcion editar conductor */
    public function update(Request $request, $id) {
        $request->validate([
            'matricula' => 'required|string|max:30',
            'marca' => 'nullable|string|max:30',
            'modelo' => 'nullable|string|max:30',
            'cap_asientos' => 'required|integer',
            'tipo' => 'nullable|string|max:30',
        ]);

        $buses = Bus::findOrFail($id);

        $buses->matricula = $request->matricula;
        $buses->marca = $request->marca;
        $buses->modelo = $request->modelo;
        $buses->cap_asientos = $request->cap_asientos;
        $buses->tipo = $request->tipo;
        
        $buses->save();

        return response()->json([
            'success' => true,
            'message' => 'Bus actualizado correctamente',
            'data' => $buses ]);
    }

}
