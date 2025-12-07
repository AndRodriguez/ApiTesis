<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Permiso;
use Illuminate\Http\Request;

class RolPermisoController extends Controller
{
    public function index($rolId)
    {
        $rol = Rol::with('permisos')->findOrFail($rolId);
        return response()->json($rol->permisos);
    }

    public function attach(Request $request, $rolId)
    {
        $data = $request->validate([
            'permisos' => 'required|array|min:1',
            'permisos.*' => 'integer|exists:permisos,id_permiso',
        ]);

        $rol = Rol::find($rolId);
        $rol->permisos()->syncWithoutDetaching($data['permisos']);

        return response()->json(['message' => 'Permisos asignados'], 200);
    }

    public function detach($rolId, $permisoId)
    {
        $rol = Rol::find($rolId);
        Permiso::find($permisoId);

        $rol->permisos()->detach($permisoId);
        return response()->json(['message' => 'Permiso retirado'], 200);
    }
}