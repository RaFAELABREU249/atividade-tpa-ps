<?php

namespace App\Http\Controllers;

use App\Models\Estudo;
use Illuminate\Http\Request;

class EstudoController extends Controller
{
    public function index()
    {
        return response()->json(Estudo::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inicio'         => 'required|date',
            'fim'            => 'nullable|date|after_or_equal:inicio',
            'duracaoMinutos' => 'required|integer|min:0',
            'concluido'      => 'boolean'
        ]);

        $estudo = Estudo::create($validated);
        return response()->json($estudo, 201);
    }

    public function show(string $id)
    {
        $estudo = Estudo::find($id);

        if (!$estudo) {
            return response()->json(['message' => 'Estudo não encontrado'], 404);
        }

        return response()->json($estudo, 200);
    }

    public function update(Request $request, string $id)
    {
        $estudo = Estudo::find($id);

        if (!$estudo) {
            return response()->json(['message' => 'Estudo não encontrado'], 404);
        }

        $validated = $request->validate([
            'inicio'         => 'sometimes|required|date',
            'fim'            => 'sometimes|nullable|date|after_or_equal:inicio',
            'duracaoMinutos' => 'sometimes|required|integer|min:0',
            'concluido'      => 'sometimes|boolean'
        ]);

        $estudo->update($validated);
        return response()->json($estudo, 200);
    }

    public function destroy(string $id)
    {
        $estudo = Estudo::find($id);

        if (!$estudo) {
            return response()->json(['message' => 'Estudo não encontrado'], 404);
        }

        $estudo->delete();
        return response()->json(null, 204);
    }
}