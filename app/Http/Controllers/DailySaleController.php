<?php

namespace App\Http\Controllers;

use App\Helpers\StockHelper;
use App\Models\Hotel;
use App\Models\MyItem;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\User;
use Carbon\Carbon;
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




    public function indexBLR()
    {
        return view('dailySaleBLR.index');
    }


    public function reportBLR(Request $request)
    {
        $request->validate([
            'Start_Date' => 'required|date',
            'End_Date' => 'required|date|after_or_equal:Start_Date',
        ]);

        // Keep as Carbon instance
        $startDate = Carbon::parse($request->Start_Date);
        $endDate = Carbon::parse($request->End_Date);

        $hotelId = session('hotelId');

        $hotel = Hotel::where('isVisible', 1)
            ->where('hotelId', $hotelId)
            ->firstOrFail();

        $userName = Auth::user()->name;
        $hotelId = $hotel->hotelId;
        $hotelName = $hotel->hotelName;
        $licenceNo = $hotel->licenceNo;
        $address = $hotel->address;

        $items = MyItem::with(['GIDetails.Size', 'GItem'])
            ->where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->get();

        // Aggregate purchases
        $purchaseDetails = PurchaseDetail::selectRaw('giDetailId, SUM(qty) as total_qty, purchase.tpDate')
            ->join('trn_purchase as purchase', 'trn_purchase_details.pId', '=', 'purchase.pId')
            ->where('trn_purchase_details.hotelId', $hotelId)
            ->where('trn_purchase_details.isVisible', 1)
            ->where('purchase.isVisible', 1)
            ->groupBy('giDetailId', 'purchase.tpDate')
            ->get()
            ->groupBy('giDetailId')
            ->map(fn($group) => $group->keyBy(fn($item) => Carbon::parse($item->tpDate)->format('Y-m-d')));

        // Aggregate sales
        $saleDetails = SaleDetail::selectRaw('giDetailId, SUM(saleQty) as total_qty, sale.date')
            ->join('trn_sale as sale', 'trn_sale_details.sId', '=', 'sale.sId')
            ->where('trn_sale_details.hotelId', $hotelId)
            ->where('trn_sale_details.isVisible', 1)
            ->where('sale.isVisible', 1)
            ->groupBy('giDetailId', 'sale.date')
            ->get()
            ->groupBy('giDetailId')
            ->map(fn($group) => $group->keyBy(fn($item) => Carbon::parse($item->date)->format('Y-m-d')));

        $typesMapping = [
            1 => 'Spirit_Total',
            2 => 'Wine_Total',
            3 => 'Fermented_Total',
            4 => 'Mild_Total',
            5 => 'Country_Total',
        ];

        $details = [];
        $currentDate = $startDate->copy();

        // dd($items);

        while ($currentDate->lte($endDate)) {
            $dayData = [
                'Start_Date' => $currentDate->format('Y-m-d'),
            ];

            foreach ($typesMapping as $typeId => $key) {
                $dayData[$key] = [];


                $filteredItems = $items->filter(fn($i) => $i->GItem->typeId == $typeId);

                // dd($filteredItems);

                $totalInitial = $totalOpPurchase = $totalOpSale = $totalPurchase = $totalSale = 0;

                foreach ($filteredItems as $item) {
                    // $ml = (int) str_replace('ML', '', $item->GIDetails->Size->sizeML);
                    $ml = (int) $item->GIDetails->Size->sizeML;
                    $relation = $item->GIDetails->relation;
                    $giId = $item->giDetailId;

                    $totalInitial += StockHelper::toLiters($item->initialStock, $ml, $relation, $typeId);

                    if (isset($purchaseDetails[$giId])) {
                        foreach ($purchaseDetails[$giId] as $date => $pd) {
                            $pdDate = Carbon::parse($date);
                            if ($pdDate->lt($currentDate)) {
                                $totalOpPurchase += StockHelper::toLiters($pd->total_qty, $ml, $relation, $typeId);
                            } elseif ($pdDate->eq($currentDate)) {
                                $totalPurchase += StockHelper::toLiters($pd->total_qty, $ml, $relation, $typeId);
                            }
                        }
                    }
                    // dd($purchaseDetails);

                    if (isset($saleDetails[$giId])) {
                        foreach ($saleDetails[$giId] as $date => $sd) {
                            $sdDate = Carbon::parse($date);
                            if ($sdDate->lt($currentDate)) {
                                $totalOpSale += StockHelper::toLiters($sd->total_qty, $ml, $relation, $typeId);
                            } elseif ($sdDate->eq($currentDate)) {
                                $totalSale += StockHelper::toLiters($sd->total_qty, $ml, $relation, $typeId);
                            }
                        }
                    }
                }

                $totalOpening = $totalInitial + $totalOpPurchase - $totalOpSale;
                $totalClosing = $totalOpening + $totalPurchase - $totalSale;

                $dayData[$key][] = [
                    'Total_Opening_Stock' => number_format($totalOpening / 1000, 2),
                    'Total_Purchase_Ltr' => number_format($totalPurchase / 1000, 2),
                    'Total_Sale_Ltr' => number_format($totalSale / 1000, 2),
                    'Total_Closing_Stock' => number_format($totalClosing / 1000, 2),
                ];
            }

            $details[] = $dayData;
            $currentDate->addDay();
        }

        // dd($details, $typesMapping);
        return view('dailySaleBLR.report', compact(
            'userName',
            'hotelId',
            'hotelName',
            'licenceNo',
            'address',
            'details',
            'typesMapping',
            'startDate',
            'endDate'
        ));
    }

}