<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    // GET /api/libros
    public function index()
    {
        return response()->json(
            Libro::with(['categoria', 'autores'])->get(),
            200
        );
    }

    // GET /api/libros/{id}
    public function show($id)
    {
        $libro = Libro::with(['categoria', 'autores'])->find($id);

        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        return response()->json($libro, 200);
    }

    // POST /api/libros
    public function store(Request $request)
    {
        $request->validate([
            'titulo'          => 'required|string|max:255',
            'ano_publicacion' => 'required|integer',
            'id_categoria'    => 'required|exists:categorias,id',
            'autores'         => 'nullable|array',
            'autores.*'       => 'exists:autores,id',
        ]);

        $libro = Libro::create($request->only('titulo', 'ano_publicacion', 'id_categoria'));

        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']), 201);
    }

    // PUT /api/libros/{id}
    public function update(Request $request, $id)
    {
        $libro = Libro::find($id);

        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $request->validate([
            'titulo'          => 'sometimes|required|string|max:255',
            'ano_publicacion' => 'sometimes|required|integer',
            'id_categoria'    => 'sometimes|required|exists:categorias,id',
            'autores'         => 'nullable|array',
            'autores.*'       => 'exists:autores,id',
        ]);

        $libro->update($request->only('titulo', 'ano_publicacion', 'id_categoria'));

        if ($request->has('autores')) {
            $libro->autores()->sync($request->autores);
        }

        return response()->json($libro->load(['categoria', 'autores']), 200);
    }

    // DELETE /api/libros/{id}
    public function destroy($id)
    {
        $libro = Libro::find($id);

        if (!$libro) {
            return response()->json(['message' => 'Libro no encontrado'], 404);
        }

        $libro->delete();

        return response()->json(['message' => 'Libro eliminado correctamente'], 200);
    }
}
