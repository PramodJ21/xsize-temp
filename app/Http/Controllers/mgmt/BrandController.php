<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\support\Facades\Validator;

class BrandController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view brand')->only('index');
    }
    public function index()
    {
        $brand = Brand::where('isVisible', 1)->with('type')->get();
        $types = Type::where('isVisible', 1)->get();

        return view('mgmt.brands', compact('brand', 'types'));
    }

    public function store(Request $request)
    {
        // dd($request);
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:trn_brands,brandName|min:3',
            'typeId' => 'required'
        ]);

        if ($validator->passes()) {
            Brand::create(['brandName' => $request->name, 'typeId' => $request->typeId]);
            return response()->json(['success' => true, 'message' => 'Brand created successfully!']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $brand = Brand::where('brandId', $id)->first();
        if (!$brand) {
            return redirect()->back()->with('error', 'Brand not found.');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:3',
            'typeId' => 'required'

        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $brand->brandName = $request->name;
        $brand->typeId = $request->typeId;
        $brand->save();
        return redirect()->back()->with('success', 'Brand updated successfully.');
    }

    public function delete(Request $request)
    {
        $brand = Brand::where('brandId', $request->id)->first();
        if (!$brand) {
            return response()->json(['success' => false, 'errors' => 'Brand not found.']);
        }
        $brand->isVisible = 0;
        $brand->save();
        return response()->json(['success' => true, 'message' => 'Brand deleted successfully!']);
    }
}
