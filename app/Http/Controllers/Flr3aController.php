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
        $request->validate([
            'Start_Date' => 'required|string',
            'End_Date' => 'required|string',
        ]);

        $hotelId = session('hotelId');
        $startDate = $request->input('Start_Date');
        $endDate = $request->input('End_Date');

        if (!$hotelId) {
            return redirect()->back()->with('error', 'Hotel ID not found in session.');
        }

        // Get items with relationships
        $myItems = MyItem::select(['hotelId', 'gItemId', 'giDetailId', 'initialStock'])
        ->with([
            'GItem:gItemId,gitemName,typeId,qualityId',
            'GIDetails:giDetailId,sizeId,relation'
        ])
        ->where('hotelId', $hotelId)
        ->where('isVisible', 1)
        ->where('isActive', 1)
        ->get();


        dd($myItems->toArray());

        // Return view with data
        return view('flr3a.report', compact('myItems', 'startDate', 'endDate'));
    }
}
