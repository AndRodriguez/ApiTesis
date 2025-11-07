<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Estudiante::with('usuario')->get());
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
        $request->validate([
            'id_estudiante' => 'required|exists:usuarios,id_usuario|unique:estudiantes,id_estudiante',
            'codigo_alumno' => 'required|unique:estudiantes,codigo_alumno',
            'carrera' => 'nullable|string',
            'ciclo_academico' => 'nullable|string',
        ]);

        $estudiante = Estudiante::create($request->all());
        return response()->json($estudiante, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $estudiante = Estudiante::with('usuario')->findOrFail($id);
        return response()->json($estudiante);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Estudiante $estudiante)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->update($request->all());
        return response()->json($estudiante);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Estudiante::destroy($id);
        return response()->json(null, 204);
    }
}
