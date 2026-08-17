<?php

namespace App\Http\Controllers;

use App\Models\Estudante;
use Illuminate\Http\Request;

class EstudanteController extends Controller
{
    public function index()
    {
        $estudantes = Estudante::all();
        return response()->json($estudantes, 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:estudantes',
            'senha' => 'required|string',
            'xpTotal' => 'integer',
            'temaDeCores' => 'string',
            'metaDiariaMinutos' => 'required|integer',
            'assinatura' => 'boolean'
        ]);

        $estudante = Estudante::create($validated);
        
        return response()->json($estudante, 201);
    }

    // GET /api/estudantes/{id}
    public function show(string $id)
    {
        $estudante = Estudante::find($id);

        if (!$estudante) {
            return response()->json(['message' => 'Estudante não encontrado'], 404);
        }

        return response()->json($estudante, 200);
    }

    public function update(Request $request, string $id)
    {
        $estudante = Estudante::find($id);

        if (!$estudante) {
            return response()->json(['message' => 'Estudante não encontrado'], 404);
        }

        $estudante->update($request->all());

        return response()->json($estudante, 200);
    }

    public function destroy(string $id)
    {
        $estudante = Estudante::find($id);

        if (!$estudante) {
            return response()->json(['message' => 'Estudante não encontrado'], 404);
        }

        $estudante->delete();

        return response()->json(null, 204);
    }
}