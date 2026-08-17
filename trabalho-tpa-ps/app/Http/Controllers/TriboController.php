<?php

namespace App\Http\Controllers;

use App\Models\Tribo;
use Illuminate\Http\Request;

class TriboController extends Controller
{
    public function index()
    {
        return response()->json(Tribo::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'materia' => 'required|string|max:255'
        ]);

        $tribo = Tribo::create($validated);
        return response()->json($tribo, 201);
    }

    public function show(string $id)
    {
        $tribo = Tribo::find($id);

        if (!$tribo) {
            return response()->json(['message' => 'Tribo não encontrada'], 404);
        }

        return response()->json($tribo, 200);
    }

    public function update(Request $request, string $id)
    {
        $tribo = Tribo::find($id);

        if (!$tribo) {
            return response()->json(['message' => 'Tribo não encontrada'], 404);
        }

        $validated = $request->validate([
            'materia' => 'sometimes|required|string|max:255'
        ]);

        $tribo->update($validated);
        return response()->json($tribo, 200);
    }

    public function destroy(string $id)
    {
        $tribo = Tribo::find($id);

        if (!$tribo) {
            return response()->json(['message' => 'Tribo não encontrada'], 404);
        }

        $tribo->delete();
        return response()->json(null, 204);
    }
}