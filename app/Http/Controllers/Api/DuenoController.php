<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dueno;
use Illuminate\Http\Request;

class DuenoController extends Controller
{
    public function index()
    {
        $listaDuenos = Dueno::with('animales')->get();
        return response()->json($listaDuenos);
    }

    public function store(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
        ]);

        $duenoCreado = Dueno::create($datosValidados);

        return response()->json($duenoCreado, 201);
    }

    public function show($idDueno)
    {
        $duenoEncontrado = Dueno::with('animales')->find($idDueno);

        if (!$duenoEncontrado) {
            return response()->json(['mensaje' => 'Dueño no encontrado'], 404);
        }

        return response()->json($duenoEncontrado);
    }

    public function update(Request $request, $idDueno)
    {
        $duenoEncontrado = Dueno::find($idDueno);

        if (!$duenoEncontrado) {
            return response()->json(['mensaje' => 'Dueño no encontrado'], 404);
        }

        $datosValidados = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellido' => ['required', 'string', 'max:255'],
        ]);

        $duenoEncontrado->update($datosValidados);

        return response()->json($duenoEncontrado);
    }

    public function destroy($idDueno)
    {
        $duenoEncontrado = Dueno::find($idDueno);

        if (!$duenoEncontrado) {
            return response()->json(['mensaje' => 'Dueño no encontrado'], 404);
        }

        // Al borrar el dueño, se borran sus animales por cascadeOnDelete()
        $duenoEncontrado->delete();

        return response()->json(['mensaje' => 'Dueño eliminado correctamente']);
    }
}
