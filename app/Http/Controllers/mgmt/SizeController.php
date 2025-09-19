<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SizeController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:view size')->only('index');
    }
    public function index()
    {
        $sizes = Size::where('isVisible', 1)->get();
        return view('mgmt.sizes', compact('sizes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|Integer',
        ]);
        if ($validator->passes()) {
            Size::create(['sizeML' => $request->name]);
            return response()->json(['success' => true, 'message' => 'Size created succesfully']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $size = Size::where('sizeId', $id)->first();
        if (!$size) {
            return redirect()->back()->with('error', 'Size not found');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|Integer',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $size->sizeML = $request->name;
        $size->save();
        return redirect()->back()->with('success', 'Size updated successfully');
    }

    public function delete(Request $request)
    {
        $size = Size::where('sizeId', $request->id)->first();
        if (!$size) {
            return response()->json(['success' => false, 'errors' => 'Size not found']);
        }
        $size->isVisible = 0;
        $size->save();
        return response()->json(['success' => true, 'message' => 'Size deleted successfully']);
    }
}
