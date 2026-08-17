<?php

namespace App\Http\Controllers;

use App\Models\ResumoSemanal;
use Illuminate\Http\Request;

class ResumoSemanalController extends Controller
{
    public function index()
    {
        return response()->json(ResumoSemanal::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dataInicio'     => 'required|date',
            'dataFim'        => 'required|date|after_or_equal:dataInicio',
            'horasEstudadas' => 'required|numeric|min:0',
            'vezesDistraiu'  => 'required|integer|min:0',
            'progressoPet'   => 'required|numeric|min:0'
        ]);

        $resumo = ResumoSemanal::create($validated);
        return response()->json($resumo, 201);
    }

    public function show(string $id)
    {
        $resumo = ResumoSemanal::find($id);

        if (!$resumo) {
            return response()->json(['message' => 'Resumo Semanal não encontrado'], 404);
        }

        return response()->json($resumo, 200);
    }

    public function update(Request $request, string $id)
    {
        $resumo = ResumoSemanal::find($id);

        if (!$resumo) {
            return response()->json(['message' => 'Resumo Semanal não encontrado'], 404);
        }

        $validated = $request->validate([
            'dataInicio'     => 'sometimes|required|date',
            'dataFim'        => 'sometimes|required|date|after_or_equal:dataInicio',
            'horasEstudadas' => 'sometimes|required|numeric|min:0',
            'vezesDistraiu'  => 'sometimes|required|integer|min:0',
            'progressoPet'   => 'sometimes|required|numeric|min:0'
        ]);

        $resumo->update($validated);
        return response()->json($resumo, 200);
    }

    public function destroy(string $id)
    {
        $resumo = ResumoSemanal::find($id);

        if (!$resumo) {
            return response()->json(['message' => 'Resumo Semanal não encontrado'], 404);
        }

        $resumo->delete();
        return response()->json(null, 204);
    }
}