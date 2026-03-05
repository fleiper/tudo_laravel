<?php

namespace App\Http\Controllers;

use App\Models\Subtarefa;
use Illuminate\Http\Request;

class SubtarefaController extends Controller
{
    public function index()
    {
        return Subtarefa::all();
    }

    public function store(Request $request)
    {
        $subtarefa = Subtarefa::create($request->all());
        return response()->json($subtarefa, 201);
    }

    public function show($id)
    {
        return Subtarefa::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $subtarefa = Subtarefa::findOrFail($id);
        $subtarefa->update($request->all());

        return response()->json($subtarefa);
    }

    public function destroy($id)
    {
        Subtarefa::destroy($id);
        return response()->json(['mensagem' => 'Subtarefa deletada']);
    }
}