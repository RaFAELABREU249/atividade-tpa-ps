<?php

namespace App\Http\Controllers;

use App\Models\BlocoDeNotas;
use Illuminate\Http\Request;

class BlocoDeNotasController extends Controller
{
    public function index()
    {
        return response()->json(BlocoDeNotas::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'conteudo' => 'nullable|string',
            'hotkey'   => 'nullable|string|max:50'
        ]);

        $bloco = BlocoDeNotas::create($validated);
        return response()->json($bloco, 201);
    }

    public function show(string $id)
    {
        $bloco = BlocoDeNotas::find($id);

        if (!$bloco) {
            return response()->json(['message' => 'Bloco de Notas não encontrado'], 404);
        }

        return response()->json($bloco, 200);
    }

    public function update(Request $request, string $id)
    {
        $bloco = BlocoDeNotas::find($id);

        if (!$bloco) {
            return response()->json(['message' => 'Bloco de Notas não encontrado'], 404);
        }

        $validated = $request->validate([
            'conteudo' => 'sometimes|nullable|string',
            'hotkey'   => 'sometimes|nullable|string|max:50'
        ]);

        $bloco->update($validated);
        return response()->json($bloco, 200);
    }

    public function destroy(string $id)
    {
        $bloco = BlocoDeNotas::find($id);

        if (!$bloco) {
            return response()->json(['message' => 'Bloco de Notas não encontrado'], 404);
        }

        $bloco->delete();
        return response()->json(null, 204);
    }
}