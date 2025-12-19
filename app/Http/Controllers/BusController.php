<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Bus;

class BusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('bus.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /* Funcion rescata datos de la DB y la envia al DataTable de la Vista  */
    public function data()
    {
        $bus = Bus::select(
            'id',
            'num_bus',
            'matricula',
            'marca',
            'modelo',
            'cap_asientos',
            'categoria',
        )
            ->where('estado', true)
            ->orderby('id', 'asc')
            ->get();

        return response()->json(['data' => $bus]);
        /* respuesta JSON al DataTable en data*/
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         try {
        // Validación mínima coincidir con DB
        /* $data = $request->validate([
            'nombre_terminal' => 'required|string|max:50',
            'direccion' => 'required|string|max:100',
            'departamento' => 'required|string|max:20',

        ]); */
        
        $request->validate([
            'numero_bus' => 'required|integer',
            'matricula' => 'required|string|max:100',
            'marca' => 'required|string|max:20',
            'modelo' => 'nullable|string|max:20',
            'cantidad_asientos' => 'required|integer',
            'categoria' => 'required|string|max:20',
        ]);

        // Mapeamos manualmente para que coincida con la DB
        $bus = Bus::create([
            'num_bus' => $request->numero_bus,
            'matricula' => $request->matricula,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'cap_asientos' => $request->cantidad_asientos,
            'categoria' => $request->categoria,
            'estado'       => true,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Bus creado correctamente',
            'bus' => $bus,
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'success'  => false,
            'message'  => 'Error al crear bus: ' . $e->getMessage(),
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    /* EDITAR CONDUCTOR */
    public function show($id)
    {
        $bus = Bus::select(
            'id',
            'num_bus',
            'matricula',
            'marca',
            'modelo',
            'cap_asientos',
            'categoria',     
        )
            ->where('estado', true)
            ->where('id', $id)
            ->first();

        return response()->json($bus);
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
    /* EDITAR TERMINAL */
    public function update(Request $request, $id)
    {
        $request->validate([
            'numero_bus' => 'required|integer',
            'matricula' => 'required|string|max:100',
            'marca' => 'required|string|max:20',
            'modelo' => 'nullable|string|max:20',
            'cantidad_asientos' => 'required|integer',
            'categoria' => 'required|string|max:20',
        ]);

        $bus = Bus::findOrFail($id);

        $bus->num_bus = $request->numero_bus;
        $bus->matricula = $request->matricula;
        $bus->marca = $request->marca;
        $bus->modelo = $request->modelo;
        $bus->cap_asientos = $request->cantidad_asientos;
        $bus->categoria = $request->categoria;

        $bus->save();

        return response()->json([
            'success' => true,
            'message' => 'Bus actualizado correctamente',
            'data' => $bus
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    /* ELIMINAR TERMINAL*/
    public function destroy($id)
    {
        $bus = Bus::find($id);

        if ($bus) {
            $bus->estado = false; // eliminación lógica
            $bus->save();
            return response()->json([ /* respuesta que se envia a la vista */
                'success' => true,
                'message' => 'Bus eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Bus no encontrado'
        ]);
    }
}
