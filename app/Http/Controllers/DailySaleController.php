<?php

namespace App\Http\Controllers;

use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class DailySaleController extends Controller
{
    public function index()
    {
        return view('dailySale.index');
    }


    public function report(Request $request)
    {
        // dd($request->all());
app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function getSalesReport(Request $request)
    {
        $request->validate([
            'Start_Date' => 'required|date',
            'End_Date'   => 'required|date|after_or_equal:Start_Date',
        ]);

        $hotelId = session('hotelId'); 
        $userId  = auth()->id();  

        $hotel = Hotel::with(['sales' => function ($q) use ($request) {
            $q->whereBetween('Date', [
                $request->Start_Date,
                $request->End_Date
            ])->where('isVisible', 1);
        }])->where('isVisible', 1)
          ->where('Hotel_Id', $hotelId)
          ->first();

        if (!$hotel) {
            return response()->json(['error' => 'Hotel not found'], 404);
        }

        // ✅ Aggregate sales by Date
        $salesSummary = Sale::selectRaw('Date, SUM(CAST(Amount as int)) as TotalAmount')
            ->where('Hotel_Id', $hotelId)
            ->where('Is_Visible', 'Y')
            ->whereBetween('Date', [$request->Start_Date, $request->End_Date])
            ->groupBy('Date')
            ->get();

        return response()->json([
            'Hotel' => [
                'Hotel_Name'    => $hotel->Hotel_Name,
                'Hotel_Location'=> $hotel->Hotel_Location,
                'Licence_No'    => $hotel->Licence_No,
                'Address'       => $hotel->Address,
                'Type'          => $hotel->Type,
            ],
            'Details' => $salesSummary,
        ]);
    }
        return view('dailySale.report', compact('user', 'activities', 'startDate', 'endDate', 'viewFile', 'hotelName', 'startDateInput', 'endDateInput'));

    }
}