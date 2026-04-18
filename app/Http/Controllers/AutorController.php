<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    // GET /api/autores
    public function index()
    {
        return response()->json(Autor::with('libros')->get(), 200);
    }

    // GET /api/autores/{id}
    public function show($id)
    {
        $autor = Autor::with('libros')->find($id);

        if (!$autor) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        return response()->json($autor, 200);
    }

    // POST /api/autores
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:150',
        ]);

        $autor = Autor::create($request->only('nombre'));

        return response()->json($autor, 201);
    }

    // PUT /api/autores/{id}
    public function update(Request $request, $id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        $request->validate([
            'nombre' => 'required|string|max:150',
        ]);

        $autor->update($request->only('nombre'));

        return response()->json($autor, 200);
    }

    // DELETE /api/autores/{id}
    public function destroy($id)
    {
        $autor = Autor::find($id);

        if (!$autor) {
            return response()->json(['message' => 'Autor no encontrado'], 404);
        }

        $autor->delete();

        return response()->json(['message' => 'Autor eliminado correctamente'], 200);
    }
}
