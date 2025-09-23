<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Flr3aController extends Controller
{

    public function index()
    {
        return view('flr3a.index');
    }

    
    public function tqFlr(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'Start_Date' => 'required|string',
            'End_Date' => 'required|string',
        ]);

        $hotelId = session('hotelId');
        $startDateInput = $request->input('Start_Date');
        $endDateInput = $request->input('End_Date');

        
        
    }

    public function tbqflr(request $request)
    {
        
    }

    
}
