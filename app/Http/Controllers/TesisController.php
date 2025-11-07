<?php

namespace App\Http\Controllers;

use App\Models\Tesis;
use Illuminate\Http\Request;

class TesisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      return response()->json(Tesis::with(['estudiante.usuario', 'asesor.usuario'])->get());  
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
            'titulo' => 'required|string',
            'resumen' => 'nullable|string',
            'estado' => 'nullable|in:en desarrollo,en revisión,aprobado,sustentado',
            'fecha_registro' => 'required|date',
            'id_estudiante' => 'required|exists:estudiantes,id_estudiante',
            'id_asesor' => 'nullable|exists:docentes,id_docente',
        ]);

        $tesis = Tesis::create($request->all());
        return response()->json($tesis, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tesis = Tesis::with(['estudiante.usuario', 'asesor.usuario'])->findOrFail($id);
        return response()->json($tesis);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tesis $tesis)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       $tesis = Tesis::findOrFail($id);
        $tesis->update($request->all());
        return response()->json($tesis);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Tesis::destroy($id);
        return response()->json(null, 204);
    }
}
