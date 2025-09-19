<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\DryDay;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class DryDayController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view dd')->only('index');
    }
    public function index()
    {
        $dryDay = DryDay::where('isVisible', 1)->get();
        // dd($dryDay);
        return view('mgmt.dryDay', compact('dryDay'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $validator = Validator::make($request->all(), [
            'eventName' => 'required|string|max:255|min:3',
            'eventDate' => 'required|date',
        ]);
        if ($validator->passes()) {
            DryDay::create(['eventName' => $request->eventName, 'eventDate' => $request->eventDate, 'modifyBy' => $user->id]);
            return response()->json(['success' => true, 'message' => 'DryDay registered succesfully']);
        } else {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }
    }

    public function update(Request $request, $id)
    {
        $dryDay = DryDay::where('dryDayId', $id)->first();
        if (!$dryDay) {
            return redirect()->back()->with('error', 'DryDay not found.');
        }
        $validator = Validator::make($request->all(), [
            'eventName' => 'required|string|max:255|min:3',
            'eventDate' => 'required|date'

        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        $dryDay->eventName = $request->eventName;
        $dryDay->eventDate = $request->eventDate;
        $dryDay->save();
        return redirect()->back()->with('success', 'DryDay updated successfully.');
    }

    public function delete(Request $request)
    {
        $dryDay = DryDay::where('dryDayId', $request->id)->first();
        if (!$dryDay) {
            return redirect()->back()->with('error', 'DryDay not found.');
        }
        $dryDay->isVisible = 0;
        $dryDay->save();
        return response()->json(['success' => true, 'message' => 'DryDay removed successfully!']);
    }
}
