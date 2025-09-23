<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Sale;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DailySaleController extends Controller
{
    public function index()
    {
        return view('dailySale.index');
    }

    public function report(Request $request)
    {
        $request->validate([
            'Start_Date' => 'required|date',
            'End_Date' => 'required|date|after_or_equal:Start_Date',
        ]);

        $startDate = Carbon::parse($request->Start_Date)->format('Y-m-d');
        $endDate = Carbon::parse($request->End_Date)->format('Y-m-d');

        $hotelId = session('hotelId');

        $hotel = Hotel::where('isVisible', 1)
            ->where('hotelId', $hotelId)
            ->first();

        if (!$hotel) {
            return response()->json(['error' => 'Hotel not found'], 404);
        }

       
        $salesSummary = Sale::selectRaw('`date`, SUM(CAST(`amount` AS INT)) AS TotalAmount')
        ->where('hotelId', $hotelId)
        ->where('isVisible', 1)
        ->whereBetween('date', [$startDate, $endDate])
        ->groupBy('date')
        ->get();
        

        // Prepare variables for view
        $userName = Auth::user()->name;
        $hotelName = $hotel->hotelName;
        $licenceNo = $hotel->licenceNo;
        $address = $hotel->address;
        $startDate = $request->Start_Date;
        $endDate = $request->End_Date;
        $Details = $salesSummary;

        // dd($Details);

        return view('dailySale.report', compact(
            'userName',
            'hotelName',
            'licenceNo',
            'address',
            'startDate',
            'endDate',
            'Details'
        ));
    }

}