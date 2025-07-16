<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\mgmt\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Type::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'typeName' => 'required|string|max:20',
            'modifyBy' => 'required|integer',
            'isVisible' => 'required|boolean'
        ]);

        

        return Type::create($validated);
    }

    /**
     * Display the specified resource.
     */
    public function show(Type $type)
    {
        return $type;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Type $type)
    {
        $validated = $request->validate([
            'typeName' => 'sometimes|required|string|max:20',
            'modifyBy' => 'sometimes|required|integer',
            'isVisible' => 'sometimes|required|boolean'
        ]);

        $type->update($validated);
        return $type;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Type $type)
    {
        $type->delete();
        return response()->noContent();
    }
}