<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehiculoController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now('America/Guatemala');

        $vehiculos = Vehiculo::with(['alquileres' => function ($q) use ($now) {
            $q->where('fin', '>=', $now);
        }])->get();

        $vehiculos = $vehiculos->map(function ($v) use ($now) {
            // Rental activo: inicio <= ahora <= fin
            $active = $v->alquileres->first(function ($a) use ($now) {
                return Carbon::parse($a->inicio) <= $now && Carbon::parse($a->fin) >= $now;
            });

            if ($active) {
                $fin = Carbon::parse($active->fin);
                $v->status = 'ocupado';
                $v->disponible_en = $fin->toDateTimeString();
                $v->disponible_en_label = 'Disponible el ' . $fin->format('d/m/Y');
                return $v;
            }

            // Cualquier reserva futura (inicio > ahora) → próximamente ocupado
            $future = $v->alquileres->filter(function ($a) use ($now) {
                return Carbon::parse($a->inicio) > $now;
            })->sortBy('inicio')->first();

            if ($future) {
                $inicio = Carbon::parse($future->inicio);
                $v->status = 'proximo';
                $v->disponible_en = $inicio->toDateTimeString();
                $v->disponible_en_label = 'Reservado desde el ' . $inicio->format('d/m/Y');
                return $v;
            }

            $v->status = 'disponible';
            $v->disponible_en = null;
            $v->disponible_en_label = null;
            return $v;
        });

        // Agregar URL pública de imagen a cada vehículo
        $vehiculos = $vehiculos->map(function ($v) {
            $v->imagen_url = $v->imagen ? url(Storage::url($v->imagen)) : null;
            return $v;
        });

        if ($filter = $request->query('status')) {
            $vehiculos = $vehiculos->filter(fn($v) => $v->status === $filter)->values();
        }

        return response()->json($vehiculos, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $placa = $request->input('placa');
        $vehiculo = Vehiculo::where('placa', $placa)->first();
        if ($vehiculo) {
            return response()->json(['message' => 'El vehículo ya esta registrado'], 403);
        }

        $request->validate([
            'placa' => 'required|unique:vehiculos',
            'marca' => 'required',
            'modelo' => 'required',
            'year' => 'required|integer',
            'imagen' => 'nullable|image|max:4096',
        ]);

        $data = $request->only(['placa', 'marca', 'modelo', 'year']);

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('vehiculos', 'public');
        }

        $vehiculo = Vehiculo::create($data);
        $vehiculo->imagen_url = $vehiculo->imagen ? url(Storage::url($vehiculo->imagen)) : null;

        return response()->json($vehiculo, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $vehiculo = Vehiculo::find($id);

        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }

        return response()->json($vehiculo, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $vehiculo = Vehiculo::find($id);

        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }

        $vehiculo->update($request->all());

        return response()->json($vehiculo, 200);
    }

    public function uploadImagen(Request $request, string $id)
    {
        $vehiculo = Vehiculo::find($id);

        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }

        $request->validate([
            'imagen' => 'required|image|max:4096',
        ]);

        if ($vehiculo->imagen) {
            Storage::disk('public')->delete($vehiculo->imagen);
        }

        $vehiculo->imagen = $request->file('imagen')->store('vehiculos', 'public');
        $vehiculo->save();
        $vehiculo->imagen_url = url(Storage::url($vehiculo->imagen));

        return response()->json($vehiculo, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vehiculo = Vehiculo::find($id);

        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }

        $vehiculo->delete();

        return response()->json(['message' => 'Vehículo eliminado correctamente'], 200);
    }
}
