<?php

namespace App\Http\Controllers;

use App\Models\SessaoFoco;
use Illuminate\Http\Request;

class SessaoFocoController extends Controller
{
    public function index()
    {
        return response()->json(SessaoFoco::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'inicio'            => 'required|date',
            'fim'               => 'nullable|date|after_or_equal:inicio',
            'modoAtivo'         => 'boolean',
            'sitesBloqueados'   => 'nullable|array',
            'sitesBloqueados.*' => 'string'
        ]);

        $sessao = SessaoFoco::create($validated);
        return response()->json($sessao, 201);
    }

    public function show(string $id)
    {
        $sessao = SessaoFoco::find($id);

        if (!$sessao) {
            return response()->json(['message' => 'Sessão de Foco não encontrada'], 404);
        }

        return response()->json($sessao, 200);
    }

    public function update(Request $request, string $id)
    {
        $sessao = SessaoFoco::find($id);

        if (!$sessao) {
            return response()->json(['message' => 'Sessão de Foco não encontrada'], 404);
        }

        $validated = $request->validate([
            'inicio'            => 'sometimes|required|date',
            'fim'               => 'sometimes|nullable|date|after_or_equal:inicio',
            'modoAtivo'         => 'sometimes|boolean',
            'sitesBloqueados'   => 'sometimes|nullable|array',
            'sitesBloqueados.*' => 'string'
        ]);

        $sessao->update($validated);
        return response()->json($sessao, 200);
    }

    public function destroy(string $id)
    {
        $sessao = SessaoFoco::find($id);

        if (!$sessao) {
            return response()->json(['message' => 'Sessão de Foco não encontrada'], 404);
        }

        $sessao->delete();
        return response()->json(null, 204);
    }
}