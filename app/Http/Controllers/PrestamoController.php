<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    // GET /api/prestamos
    public function index()
    {
        return response()->json(
            Prestamo::with(['usuario', 'detalles.libro'])->get(),
            200
        );
    }

    // GET /api/prestamos/{id}
    public function show($id)
    {
        $prestamo = Prestamo::with(['usuario', 'detalles.libro'])->find($id);

        if (!$prestamo) {
            return response()->json(['message' => 'Préstamo no encontrado'], 404);
        }

        return response()->json($prestamo, 200);
    }

    // POST /api/prestamos
    public function store(Request $request)
    {
        $request->validate([
            'id_usuario'       => 'required|exists:usuarios,id',
            'fecha_prestamo'   => 'required|date',
            'fecha_devolucion' => 'nullable|date|after_or_equal:fecha_prestamo',
            'libros'           => 'nullable|array',
            'libros.*'         => 'exists:libros,id',
        ]);

        $prestamo = Prestamo::create($request->only('id_usuario', 'fecha_prestamo', 'fecha_devolucion'));

        if ($request->has('libros')) {
            foreach ($request->libros as $libroId) {
                $prestamo->detalles()->create(['id_libro' => $libroId]);
            }
        }

        return response()->json($prestamo->load(['usuario', 'detalles.libro']), 201);
    }

    // PUT /api/prestamos/{id}
    public function update(Request $request, $id)
    {
        $prestamo = Prestamo::find($id);

        if (!$prestamo) {
            return response()->json(['message' => 'Préstamo no encontrado'], 404);
        }

        $request->validate([
            'id_usuario'       => 'sometimes|required|exists:usuarios,id',
            'fecha_prestamo'   => 'sometimes|required|date',
            'fecha_devolucion' => 'nullable|date',
            'libros'           => 'nullable|array',
            'libros.*'         => 'exists:libros,id',
        ]);

        $prestamo->update($request->only('id_usuario', 'fecha_prestamo', 'fecha_devolucion'));

        if ($request->has('libros')) {
            $prestamo->detalles()->delete();
            foreach ($request->libros as $libroId) {
                $prestamo->detalles()->create(['id_libro' => $libroId]);
            }
        }

        return response()->json($prestamo->load(['usuario', 'detalles.libro']), 200);
    }

    // DELETE /api/prestamos/{id}
    public function destroy($id)
    {
        $prestamo = Prestamo::find($id);

        if (!$prestamo) {
            return response()->json(['message' => 'Préstamo no encontrado'], 404);
        }

        $prestamo->delete();

        return response()->json(['message' => 'Préstamo eliminado correctamente'], 200);
    }
}
