<?php

namespace App\Http\Controllers;

use App\Models\Boleto;
use App\Models\Conductor; //Codigo provicional
use Illuminate\Http\Request;

class BoletoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('boleto.index');
    }

    /* Creamos el método data() que enviará el mismo query que enviamos inicialmente en index() */
    public function data() {
        $boleto = Boleto::select('id')
            ->where('estado', true)
            ->get();

        return response()->json(['data' => $boleto]); /* respuesta jason cargando la consulta a var data */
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
    public function store(Request $request)
    {
        // Validación mínima 
        $data = $request->validate([
            'dni' => 'required|string|max:20',
            'nombre' => 'required|string|max:50',
        ]);
        // El modelo ahora maneja el estado automaticamente
        $data['estado'] = true;

        try {
        $boleto = Boleto::create($data);

        return response()->json([
            'success'  => true,
            'message'  => 'Bolet creado',
            'boleto' => $boleto,
        ], 201);
        } catch (\Exception $e) {
            
            return response()->json([
                'success'  => false,
                'message'  => 'Error al crear conductor: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
     /* funcion editar conductor */
    public function show($id) {
        $boleto = Boleto::select('id')
        ->where('estado', true)
        ->where('id', $id)
        ->first();

        return response()->json($boleto);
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
    public function update(Request $request, $id) {
        $request->validate([
            'dni' => 'required|string|max:20',
            'nombre' => 'required|string|max:50',
             ]);

        $boleto = Conductor::findOrFail($id);

        $boleto->dni = $request->dni;
        $boleto->nombre = $request->nombre;
        $boleto->apellido = $request->apellido;
        $boleto->celular = $request->celular;
        $boleto->direccion = $request->direccion;
        $boleto->correo_electronico = $request->correo_electronico;
        
        $boleto->save();

        return response()->json([
            'success' => true,
            'message' => 'boleto actualizado correctamente',
            'data' => $boleto ]);
    }

    /**
     * Remove the specified resource from storage.
     */
     /* funcion borrar boleto */
    public function destroy($id) {
        $boleto = Boleto::find($id);
        if ($boleto) {
            $boleto->estado = false; // eliminación lógica
            $boleto->save();
            return response()->json([
                'success' => true,
                'message' => 'boleto eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'boleto no encontrado'
        ]);
    }
}
