<?php

namespace App\Http\Controllers;

use App\Models\DocTesis;
use Illuminate\Http\Request;

class DocTesisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(DocTesis::all(), 200);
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
        $docTesis = DocTesis::create($request->all());
        return response()->json($docTesis, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $docTesis = DocTesis::find($id);
        if (!$docTesis) return response()->json(['message' => 'Documento no encontrado'], 404);
        return response()->json($docTesis, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DocTesis $docTesis)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $docTesis = DocTesis::findOrFail($id);
        $docTesis->update($request->all());
        return response()->json($docTesis, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $docTesis = DocTesis::findOrFail($id);
        $docTesis->delete();
        return response()->json(null, 204);
    }
}
