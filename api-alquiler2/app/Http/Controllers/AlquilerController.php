<?php

namespace App\Http\Controllers;

use App\Models\Alquiler;
use Illuminate\Http\Request;

class AlquilerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Alquiler::all(), 200); //Listamos Alquileres
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 'cliente',
        // 'correo',
        // 'vehiculo_id',
        // 'horas',
        // 'precio',
        // 'inicio',
        // 'fin',

        $request->validate([
            'cliente' => 'required',
            'correo' => 'required|email',
            'vehiculo_id' => 'required|integer',
            'horas' => 'required|integer',
            'precio' => 'required|numeric',
            'inicio' => 'required|date',
            'fin' => 'required|date|after_or_equal:inicio',
        ]);

        $alquiler = Alquiler::create($request->all());

        return response()->json($alquiler, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $alquiler = Alquiler::find($id);

        if (!$alquiler) {
            return response()->json(['message' => 'Alquiler no encontrado'], 404);
        }

        return response()->json($alquiler, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $alquiler = Alquiler::find($id);

        if (!$alquiler) {
            return response()->json(['message' => 'Alquiler no encontrado'], 404);
        }

        $alquiler->update($request->all());

        return response()->json($alquiler, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $alquiler = Alquiler::find($id);

        if (!$alquiler) {
            return response()->json(['message' => 'Alquiler no encontrado'], 404);
        }

        $alquiler->delete();

        return response()->json(['message' => 'Alquiler eliminado correctamente'], 200);
    }
}
