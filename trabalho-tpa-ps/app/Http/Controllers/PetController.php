<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        return response()->json(Pet::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'      => 'required|string|max:255',
            'nivel'     => 'integer|min:1',
            'descricao' => 'required|string',
            'imagem'    => 'required|string',
            'xpAtual'   => 'integer|min:0',
            'ehPadrao'  => 'boolean'
        ]);

        $pet = Pet::create($validated);
        return response()->json($pet, 201);
    }

    public function show(string $id)
    {
        $pet = Pet::find($id);

        if (!$pet) {
            return response()->json(['message' => 'Pet não encontrado'], 404);
        }

        return response()->json($pet, 200);
    }

    public function update(Request $request, string $id)
    {
        $pet = Pet::find($id);

        if (!$pet) {
            return response()->json(['message' => 'Pet não encontrado'], 404);
        }

        $validated = $request->validate([
            'nome'      => 'sometimes|required|string|max:255',
            'nivel'     => 'sometimes|integer|min:1',
            'descricao' => 'sometimes|required|string',
            'imagem'    => 'sometimes|required|string',
            'xpAtual'   => 'sometimes|integer|min:0',
            'ehPadrao'  => 'sometimes|boolean'
        ]);

        $pet->update($validated);
        return response()->json($pet, 200);
    }

    public function destroy(string $id)
    {
        $pet = Pet::find($id);

        if (!$pet) {
            return response()->json(['message' => 'Pet não encontrado'], 404);
        }

        $pet->delete();
        return response()->json(null, 204);
    }
}