<?php

namespace App\Http\Controllers;

use App\Models\GlobalItemDetail;
use App\Models\Hotel;
use App\Models\MyItem;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Http\Request;

class Flr3aController extends Controller
{

    public function index()
    {
        return view('flr3a.index');
    }

    
    public function report(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'Start_Date' => 'required|string',
            'End_Date' => 'required|string',
        ]);

        $hotelId = session('hotelId');
        $startDateInput = $request->input('Start_Date');
        $endDateInput = $request->input('End_Date');

        $startDate = date('Y-m-d', strtotime($startDateInput));
        $endDate = date('Y-m-d', strtotime($endDateInput));

        $hotel = Hotel::find($hotelId);
        $myItems = MyItem::where('hotelId', $hotelId)->with('globalItemDetail')->get();

        dd($myItems);
        $purchases = Purchase::where('hotelId', $hotelId)
            ->whereBetween('billDate', [$startDate, $endDate])
            ->with('purchaseDetails')
            ->get();
        $sales = Sale::where('hotelId', $hotelId)
            ->whereBetween('billDate', [$startDate, $endDate])
            ->with('saleDetails')
            ->get();
        

        
    }
    
}
