<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Terminal;

class TerminalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('terminal.index');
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
        $terminal = Terminal::select(
            'id',
            'nombre',
            'direccion',
            'departamento'
        )
            ->where('estado', true)
            ->orderby('id', 'asc')
            ->get();

        return response()->json(['data' => $terminal]);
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
            'nombre_terminal' => 'required|string|max:50',
            'direccion' => 'required|string|max:100',
            'departamento' => 'required|string|max:20',
        ]);

        // Mapeamos manualmente para que coincida con la DB
        $terminal = Terminal::create([
            'nombre'       => $request->nombre_terminal, // Cambiado de nombre_terminal a nombre
            'direccion'    => $request->direccion,
            'departamento' => $request->departamento,
            'estado'       => true,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Terminal creada correctamente',
            'terminal' => $terminal,
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'success'  => false,
            'message'  => 'Error al crear terminal: ' . $e->getMessage(),
        ], 500);
    }
    }

    /**
     * Display the specified resource.
     */
    /* EDITAR CONDUCTOR */
    public function show($id)
    {
        $terminal = Terminal::select(
            'id',
            'nombre',
            'direccion',
            'departamento'
        )
            ->where('estado', true)
            ->where('id', $id)
            ->first();

        return response()->json($terminal);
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
            'nombre_terminal' => 'required|string|max:50',
            'direccion' => 'required|string|max:100',
            'departamento' => 'required|string|max:20',

        ]);

        $terminal = Terminal::findOrFail($id);

        $terminal->nombre = $request->nombre_terminal;
        $terminal->direccion = $request->direccion;
        $terminal->departamento = $request->departamento;


        $terminal->save();

        return response()->json([
            'success' => true,
            'message' => 'terminal actualizado correctamente',
            'data' => $terminal
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    /* ELIMINAR TERMINAL*/
    public function destroy($id)
    {
        $terminal = Terminal::find($id);

        if ($terminal) {
            $terminal->estado = false; // eliminación lógica
            $terminal->save();
            return response()->json([ /* respuesta que se envia a la vista */
                'success' => true,
                'message' => 'terminal eliminado correctamente'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'terminal no encontrado'
        ]);
    }
}
