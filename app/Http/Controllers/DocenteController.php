<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use Illuminate\Http\Request;

class DocenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Docente::with('usuario')->get());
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
            'id_docente' => 'required|exists:usuarios,id_usuario|unique:docentes,id_docente',
            'especialidad' => 'nullable|string',
            'categoria' => 'nullable|string',
        ]);

        $docente = Docente::create($request->all());
        return response()->json($docente, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $docente = Docente::with('usuario')->findOrFail($id);
        return response()->json($docente);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Docente $docente)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $docente = Docente::findOrFail($id);
        $docente->update($request->all());
        return response()->json($docente);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       Docente::destroy($id);
       return response()->json(null, 204);
    }
}
