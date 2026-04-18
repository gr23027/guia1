<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        return response()->json(
            User::all(), 
            200
        );
    }

    // GET /api/users/{id}
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        return response()->json($user, 200);
    }

    // POST /api/users
    public function store(Request $request)
    {
        $request->validate([
            'nombre'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:usuarios',
            'telefono' => 'required|string|max:255',
        ]);

        $user = User::create([
            'nombre'     => $request->nombre,
            'email'    => $request->email,
            'telefono' => $request->telefono,
        ]);

        return response()->json($user, 201);
    }

    // PUT /api/users/{id}
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $request->validate([
            'nombre'     => 'sometimes|required|string|max:255',
            'email'    => 'sometimes|required|string|email|max:255|unique:usuarios,email,' . $user->id,
            'telefono' => 'sometimes|required|string|max:255',
        ]);

        // Preparamos los datos a actualizar
        $data = $request->only('nombre', 'email', 'telefono');

        $user->update($data);

        return response()->json($user, 200);
    }

    // DELETE /api/users/{id}
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente'], 200);
    }
}