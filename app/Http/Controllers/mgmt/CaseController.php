<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Cases;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CaseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view case')->only('index');
    }
    public function index()
    {
        $cases = Cases::where('isVisible', 1)->get();
        return view('mgmt.cases', compact('cases'));
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:10|min:2',
        ]);
        if ($validator->passes()) {
            Cases::create(['caseName' => $request->name]);
            return response()->json(['success' => true, 'message' => 'Case created succesfully']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $case = Cases::where('caseId', $id)->first();
        if (!$case) {
            return redirect()->back()->with('error', 'Case not found');
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:10',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $case->caseName = $request->name;
        $case->save();
        return redirect()->back()->with('success', 'Case updated successfully');
    }

    public function delete(Request $request)
    {
        $case = Cases::where('caseId', $request->id)->first();
        if (!$case) {
            return response()->json(['success' => false, 'errors' => 'Case not found']);
        }
        $case->isVisible = 0;
        $case->save();
        return response()->json(['success' => true, 'message' => 'Case deleted successfully']);
    }
}
