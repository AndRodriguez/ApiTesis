<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Lista todos los roles con sus permisos asociados
        return response()->json(
            Rol::with('permisos')->get()
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_rol' => 'required|string|max:50|unique:roles,nombre_rol',
        ]);

        $rol = Rol::create([
            'nombre_rol' => $data['nombre_rol'],
        ]);

        return response()->json($rol, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Rol $rol)
    {
        // Muestra un rol con sus permisos
        $rol->load('permisos');
        return response()->json($rol);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rol $rol)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rol $rol)
    {
        $data = $request->validate([
            // unique con excepción del rol actual (PK: id_rol)
            'nombre_rol' => 'required|string|max:50|unique:roles,nombre_rol,' . $rol->id_rol . ',id_rol',
        ]);

        $rol->update([
            'nombre_rol' => $data['nombre_rol'],
        ]);

        return response()->json($rol);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rol $rol)
    {
        // Si quieres evitar borrado cuando hay usuarios asociados, descomenta:
        // if ($rol->usuarios()->exists()) {
        //     return response()->json(['message' => 'No se puede eliminar un rol con usuarios asociados'], 409);
        // }

        // Limpia vínculos de permisos y elimina
        $rol->permisos()->detach();
        $rol->delete();

        return response()->json(null, 204);
    }
}