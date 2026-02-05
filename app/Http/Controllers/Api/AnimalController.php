<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index()
    {
        $listaAnimales = Animal::with('dueno')->get();
        return response()->json($listaAnimales);
    }

    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'in:perro,gato,hamster,conejo'],
            'peso' => ['nullable', 'numeric'],
            'enfermedad' => ['nullable', 'string', 'max:255'],
            'comentarios' => ['nullable', 'string'],
            'id_dueno' => ['required', 'exists:duenos,id'],
        ]);

        $animalCreado = Animal::create($datosValidados);

        return response()->json($animalCreado, 201);
    }

    public function show($idAnimal)
    {
        $animalEncontrado = Animal::with('dueno')->find($idAnimal);

        if (!$animalEncontrado) {
            return response()->json(['mensaje' => 'Animal no encontrado'], 404);
        }

        return response()->json($animalEncontrado);
    }

    public function update(Request $request, $idAnimal)
    {
        $animalEncontrado = Animal::find($idAnimal);

        if (!$animalEncontrado) {
            return response()->json(['mensaje' => 'Animal no encontrado'], 404);
        }

        $datosValidados = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'tipo' => ['required', 'in:perro,gato,hamster,conejo'],
            'peso' => ['nullable', 'numeric'],
            'enfermedad' => ['nullable', 'string', 'max:255'],
            'comentarios' => ['nullable', 'string'],
            'id_dueno' => ['required', 'exists:duenos,id'],
        ]);

        $animalEncontrado->update($datosValidados);

        return response()->json($animalEncontrado);
    }

    public function destroy($idAnimal)
    {
        $animalEncontrado = Animal::find($idAnimal);

        if (!$animalEncontrado) {
            return response()->json(['mensaje' => 'Animal no encontrado'], 404);
        }

        $animalEncontrado->delete();

        return response()->json(['mensaje' => 'Animal eliminado correctamente']);
    }
}
