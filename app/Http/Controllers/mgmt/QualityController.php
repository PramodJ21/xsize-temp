<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Quality;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Validator;

class QualityController extends Controller
{
    public function index()
    {
        $quality = Quality::where('isVisible', 1)->get();
        return view('mgmt.qualities', compact('quality'));

    }

    public function store(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:qualities,name|min:3',
        ]);

        if ($validator->passes()) {
            Quality::create(['name' => $request->name]);
            return response()->json(['success' => true, 'message' => 'Quality created successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $quality = Quality::where('id', $id)->first();
        if (!$quality) {
            return redirect()->back()->with('error', 'Quality not found.');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:qualities,name,' . $id . '|min:3',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $quality->name = $request->name;
        $quality->save();
        return redirect()->back()->with('success', 'Quality updated successfully.');
    }

    public function delete(Request $request)
    {
        $quality = Quality::where('id', $request->id)->first();
        if (!$quality) {
            return response()->json(['success' => false, 'errors' => 'Quality not found.']);
        }
        $quality->isVisible = 0;
        $quality->save();
        return response()->json(['success' => true, 'message' => 'Quality deleted successfully!']);
    }
}
