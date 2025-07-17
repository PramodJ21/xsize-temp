<?php

namespace App\Http\Controllers;

use App\Models\Quantity;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Validator;

class QuantityController extends Controller
{
    public function index()
    {
        $quantity = Quantity::where('isVisible', 1)->get();
        return view('mgmt.qualities', compact('quantity'));
    }

    public function store(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:quantities,name|min:3',
        ]);

        if ($validator->passes()) {
            Quantity::create(['name' => $request->name]);
            return response()->json(['success' => true, 'message' => 'Quantity created successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $quantity = Quantity::where('id', $id)->first();
        if (!$quantity) {
            return redirect()->back()->with('error', 'Quantity not found.');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:quantities,name,' . $id . '|min:3',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }
        $quantity->name = $request->name;
        $quantity->save();
        return redirect()->back()->with('success', 'Quantity updated successfully.');
    }

    public function delete(Request $request)
    {
        $quantity = Quantity::where('id', $request->id)->first();
        if (!$quantity) {
            return response()->json(['success' => false, 'errors' => 'Quantity not found.']);
        }
        $quantity->isVisible = 0;
        $quantity->save();
        return response()->json(['success' => true, 'message' => 'Quantity deleted successfully!']);
    }
}
