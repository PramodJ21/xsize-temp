<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Validator;


class TypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view quality')->only('index');
    }

    public function index()
    {
        $types = Type::where('isVisible', 1)->get();
        return view('mgmt.types', compact('types'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:20|min:3',
        ]);
        if ($validator->passes()) {
            Type::create(['typeName' => $request->name]);
            return response()->json(['success' => true, 'message' => 'Type created successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $type = Type::where('typeId', $id)->first();
        if (!$type) {
            return redirect()->back()->with('error', 'Type not found.');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|max:20',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $type->typeName = $request->name;
        $type->save();
        return redirect()->back()->with('success', 'Type updated successfully.');
    }


    public function delete(Request $request)
    {
        $type = Type::where('typeId', $request->id)->first();
        if (!$type) {
            return response()->json(['success' => false, 'errors' => 'Type not found.']);
        }
        $type->isVisible = 0;
        $type->save();
        return response()->json(['success' => true, 'message' => 'Type deleted successfully!']);
    }
}
