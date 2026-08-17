<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        return response()->json(Agenda::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dataAtual' => 'required|date'
        ]);

        $agenda = Agenda::create($validated);
        return response()->json($agenda, 201);
    }

    public function show(string $id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Agenda não encontrada'], 404);
        }

        return response()->json($agenda, 200);
    }

    public function update(Request $request, string $id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Agenda não encontrada'], 404);
        }

        $validated = $request->validate([
            'dataAtual' => 'sometimes|required|date'
        ]);

        $agenda->update($validated);
        return response()->json($agenda, 200);
    }

    public function destroy(string $id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Agenda não encontrada'], 404);
        }

        $agenda->delete();
        return response()->json(null, 204);
    }
}