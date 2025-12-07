<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use Illuminate\Http\Request;

class PermisoController extends Controller
{
    public function index()
    {
        return response()->json(Permiso::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'clave' => 'required|string|max:100|unique:permisos,clave',
            'nombre' => 'required|string|max:150',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $permiso = Permiso::create($data);
        return response()->json($permiso, 201);
    }

    public function show(Permiso $permiso)
    {
        return response()->json($permiso);
    }

    public function update(Request $request, Permiso $permiso)
    {
        $data = $request->validate([
            'clave' => 'sometimes|required|string|max:100|unique:permisos,clave,' . $permiso->id_permiso . ',id_permiso',
            'nombre' => 'sometimes|required|string|max:150',
            'descripcion' => 'nullable|string|max:255',
        ]);

        $permiso->update($data);
        return response()->json($permiso);
    }

    public function destroy(Permiso $permiso)
    {
        $permiso->delete();
        return response()->json(null, 204);
    }
}