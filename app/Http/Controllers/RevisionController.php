<?php

namespace App\Http\Controllers;

use App\Models\Revision;
use Illuminate\Http\Request;

class RevisionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return response()->json(Revision::all(), 200);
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
        $revision = Revision::create($request->all());
        return response()->json($revision, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $revision = Revision::find($id);
        if (!$revision) return response()->json(['message' => 'Revisión no encontrada'], 404);
        return response()->json($revision, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Revision $revision)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $revision = Revision::findOrFail($id);
        $revision->update($request->all());
        return response()->json($revision, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $revision = Revision::findOrFail($id);
        $revision->delete();
        return response()->json(null, 204);
    }
}
