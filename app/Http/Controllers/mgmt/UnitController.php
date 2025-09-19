<?php

namespace App\Http\Controllers\Mgmt;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view unit')->only('index');
    }
    public function index()
    {
        $units = Unit::where('isVisible', 1)->get();
        return view('mgmt.units', compact('units'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:10|min:2',
        ]);
        if ($validator->passes()) {
            Unit::create(['unitName' => $request->name]);
            return response()->json(['success' => true, 'message' => 'Unit created succesfully']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::where('unitId', $id)->first();
        if (!$unit) {
            return redirect()->back()->with('error', 'Unit not found');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:10',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $unit->unitName = $request->name;
        $unit->save();
        return redirect()->back()->with('success', 'Unit updated successfully');
    }

    public function delete(Request $request)
    {
        $unit = Unit::where('unitId', $request->id)->first();
        if (!$unit) {
            return response()->json(['success' => false, 'errors' => 'Unit not found']);
        }
        $unit->isVisible = 0;
        $unit->save();
        return response()->json(['success' => true, 'message' => 'Unit deleted successfully']);
    }
}
