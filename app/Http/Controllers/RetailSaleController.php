<?php

namespace App\Http\Controllers;

use App\Helpers\StockHelper;
use App\Models\GlobalItemDetail;
use App\Models\Hotel;
use App\Models\PurchaseDetail;
use App\Models\SaleDetail;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RetailSaleController extends Controller
{
    public function index()
    {
        return view('retailSale.index');
    }

    // public function report(Request $request)
    // {


    //     $request->validate([
    //         'month' => 'required|integer|min:1|max:12',
    //         'year' => 'required|integer|min:2000|max:2100',
    //     ]);

    //     $month = str_pad($request->input('month'), 2, '0', STR_PAD_LEFT);
    //     $year = $request->input('year');

    //     $startDate = Carbon::createFromDate($year, $month, 1);
    //     $endDate = $startDate->copy()->endOfMonth();

    //     $hotelId = session('hotelId');

    //     $hotel = Hotel::where('isVisible', 1)
    //         ->where('hotelId', $hotelId)
    //         ->first();

    //     if (!$hotel) {
    //         return response()->json(['error' => 'Hotel not found'], 404);
    //     }
    //     $userName = Auth::user()->name;
    //     $hotelName = $hotel->hotelName;
    //     $licenceNo = $hotel->licenceNo;
    //     $address = $hotel->address;

    //     $response = [];

    //     $groups = [
    //         ['types' => [3], 'state' => 1, 'key' => 'Spirit_Local_Total'],
    //         ['types' => [4, 6], 'state' => 1, 'key' => 'Beer_Local_Total'],
    //         ['types' => [3], 'state' => 2, 'key' => 'Spirit_Indian_Total'],
    //         ['types' => [4, 6], 'state' => 2, 'key' => 'Beer_Indian_Total'],
    //         ['types' => [3], 'state' => 3, 'key' => 'Spirit_Imported_Total'],
    //         ['types' => [4, 6], 'state' => 3, 'key' => 'Beer_Imported_Total'],
    //     ];

    //     $response = [];

    //     foreach ($groups as $group) {
    //         $items = GlobalItemDetail::with([
    //             'Size',
    //             'GlobalItem',
    //             'PurchaseDetails' => function ($q) use ($hotelId, $startDate, $endDate) {
    //                 $q->where('hotelId', $hotelId)
    //                     ->whereHas('purchase', function ($q2) use ($startDate, $endDate) {
    //                         $q2->where('isVisible', 1)
    //                             ->where(function ($sub) use ($startDate, $endDate) {
    //                                 $sub->where('tpDate', '<', $startDate)
    //                                     ->orWhereBetween('tpDate', [$startDate, $endDate]);
    //                             });
    //                     });
    //             },
    //             'SaleDetails' => function ($q) use ($hotelId, $startDate, $endDate) {
    //                 $q->where('hotelId', $hotelId)
    //                     ->whereHas('sale', function ($q2) use ($startDate, $endDate) {
    //                         $q2->where('isVisible', 1)
    //                             ->where(function ($sub) use ($startDate, $endDate) {
    //                                 $sub->where('date', '<', $startDate)
    //                                     ->orWhereBetween('date', [$startDate, $endDate]);
    //                             });
    //                     });
    //             }
    //         ])
    //             ->whereHas('GlobalItem', fn($q) => $q->where('qualityId', $group['state']))
    //             ->whereHas('GlobalItem', fn($q) => $q->whereIn('typeId', $group['types']))
    //             ->get();
    //     }
    //     foreach ($items as $item) {
    //         $ml = (int) str_replace('ML', '', $item->size->Size_Name);
    //         $relation = $item->Relation;
    //         $typeId = $item->Type_Id;

    //         // Initial Stock
    //         $totalInitial += StockHelper::toLiters($item->Initial_Stock, $ml, $relation, $typeId);

    //         // Preloaded PurchaseDetails
    //         foreach ($item->PurchaseDetails as $purchase) {
    //             $date = $purchase->purchase->tpDate;
    //             if ($date < $startDate) {
    //                 $totalOpPurchase += StockHelper::toLiters($purchase->qty, $ml, $relation, $typeId);
    //             } else {
    //                 $totalPurchase += StockHelper::toLiters($purchase->qty, $ml, $relation, $typeId);
    //             }
    //         }

    //         // Preloaded SaleDetails
    //         foreach ($item->SaleDetails as $sale) {
    //             $date = $sale->sale->date;
    //             if ($date < $startDate) {
    //                 $totalOpSale += StockHelper::toLiters($sale->saleQty, $ml, $relation, $typeId);
    //             } else {
    //                 $totalSale += StockHelper::toLiters($sale->saleQty, $ml, $relation, $typeId);
    //             }
    //         }
    //     }
    //     $tables = [
    //         'Beer_Local_Total' => "Details of Retail Sales of Beer (in Bulk Ltr)<br>(only Manufactured by the breweries within Maharashtra State)",
    //         'Beer_Indian_Total' => "Details of Retail Sales of Beer (in Bulk Ltr)<br>(only Manufactured by the breweries out of Maharashtra State)",
    //         'Beer_Imported_Total' => "Details of Retail Sales of Beer (in Bulk Ltr)<br>(Imported)",
    //         'Spirit_Local_Total' => "Details of Retail Sales of Spirits (in Bulk Ltr)<br>(only Manufactured within Maharashtra State)",
    //         'Spirit_Indian_Total' => "Details of Retail Sales of Spirits (in Bulk Ltr)<br>(only Manufactured out of Maharashtra State)",
    //         'Spirit_Imported_Total' => "Details of Retail Sales of Spirits (in Bulk Ltr)<br>(Imported)",
    //     ];
    //     return view('retailSale.report', compact(
    //         'userName',
    //         'hotelName',
    //         'licenceNo',
    //         'address',
    //         'month',
    //         'year',
    //         'startDate',
    //         'endDate',
    //         'tables',
    //         'response',
    //     ));
    // }



    public function report(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2000|max:2100',
        ]);

        $month = str_pad($request->input('month'), 2, '0', STR_PAD_LEFT);
        $year = $request->input('year');

        $startDate = Carbon::createFromDate($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        $hotelId = session('hotelId');

        $hotel = Hotel::where('isVisible', 1)
            ->where('hotelId', $hotelId)
            ->first();

        if (!$hotel) {
            return response()->json(['error' => 'Hotel not found'], 404);
        }
        $userName = Auth::user()->name;
        $hotelName = $hotel->hotelName;
        $licenceNo = $hotel->licenceNo;
        $address = $hotel->address;

        $response = [];

        $groups = [
            ['types' => [3], 'state' => 1, 'key' => 'Spirit_Local_Total'],
            ['types' => [4, 6], 'state' => 1, 'key' => 'Beer_Local_Total'],
            ['types' => [3], 'state' => 2, 'key' => 'Spirit_Indian_Total'],
            ['types' => [4, 6], 'state' => 2, 'key' => 'Beer_Indian_Total'],
            ['types' => [3], 'state' => 3, 'key' => 'Spirit_Imported_Total'],
            ['types' => [4, 6], 'state' => 3, 'key' => 'Beer_Imported_Total'],
        ];

        $response = [];

        // Purchases before start date
        $purchasesBefore = PurchaseDetail::selectRaw('giDetailId, SUM(qty) as total')
            ->where('hotelId', $hotelId)
            ->whereHas('purchase', fn($q) => $q->where('tpDate', '<', $startDate)->where('isVisible', 1))
            ->groupBy('giDetailId')
            ->pluck('total', 'giDetailId');

        // Sales before start date
        $salesBefore = SaleDetail::selectRaw('giDetailId, SUM(saleQty) as total')
            ->where('hotelId', $hotelId)
            ->whereHas('sale', fn($q) => $q->where('date', '<', $startDate)->where('isVisible', 1))
            ->groupBy('giDetailId')
            ->pluck('total', 'giDetailId');

        // Purchases in range
        $purchasesRange = PurchaseDetail::selectRaw('giDetailId, SUM(qty) as total')
            ->where('hotelId', $hotelId)
            ->whereHas('purchase', fn($q) => $q->whereBetween('tpDate', [$startDate, $endDate])->where('isVisible', 1))
            ->groupBy('giDetailId')
            ->pluck('total', 'giDetailId');

        // Sales in range
        $salesRange = SaleDetail::selectRaw('giDetailId, SUM(saleQty) as total')
            ->where('hotelId', $hotelId)
            ->whereHas('sale', fn($q) => $q->whereBetween('date', [$startDate, $endDate])->where('isVisible', 1))
            ->groupBy('giDetailId')
            ->pluck('total', 'giDetailId');


        $items = GlobalItemDetail::with(['Size', 'GlobalItem'])
            ->whereHas('GlobalItem', fn($q) => $q->whereIn('qualityId', [1, 2, 3]))
            ->get();
        foreach ($groups as $group) {
            $totalInitial = $totalOpPurchase = $totalOpSale = $totalPurchase = $totalSale = 0;

            $filtered = $items->filter(
                fn($i) =>
                $i->GlobalItem->qualityId === $group['state'] &&
                in_array($i->GlobalItem->typeId, $group['types'])
            );

            foreach ($filtered as $item) {
                $ml = (int) str_replace('ML', '', $item->Size->Size_Name);
                $relation = $item->Relation;
                $typeId = $item->Type_Id;

                // Initial stock
                $totalInitial += StockHelper::toLiters($item->Initial_Stock, $ml, $relation, $typeId);

                // Pre-aggregated values
                $gid = $item->giDetailId;

                $totalOpPurchase += StockHelper::toLiters($purchasesBefore[$gid] ?? 0, $ml, $relation, $typeId);
                $totalOpSale += StockHelper::toLiters($salesBefore[$gid] ?? 0, $ml, $relation, $typeId);
                $totalPurchase += StockHelper::toLiters($purchasesRange[$gid] ?? 0, $ml, $relation, $typeId);
                $totalSale += StockHelper::toLiters($salesRange[$gid] ?? 0, $ml, $relation, $typeId);
            }

            $opening = $totalInitial + $totalOpPurchase - $totalOpSale;
            $closing = $opening + $totalPurchase - $totalSale;

            $response[$group['key']] = [
                'Total_Opening_Stock' => number_format($opening / 1000, 2),
                'Total_Purchase_Ltr' => number_format($totalPurchase / 1000, 2),
                'Total_Sale_Ltr' => number_format($totalSale / 1000, 2),
                'Total_Closing_Stock' => number_format($closing / 1000, 2),
            ];
        }
        $tables = [
            'Beer_Local_Total' => "Details of Retail Sales of Beer (in Bulk Ltr)<br>(only Manufactured by the breweries within Maharashtra State)",
            'Beer_Indian_Total' => "Details of Retail Sales of Beer (in Bulk Ltr)<br>(only Manufactured by the breweries out of Maharashtra State)",
            'Beer_Imported_Total' => "Details of Retail Sales of Beer (in Bulk Ltr)<br>(Imported)",
            'Spirit_Local_Total' => "Details of Retail Sales of Spirits (in Bulk Ltr)<br>(only Manufactured within Maharashtra State)",
            'Spirit_Indian_Total' => "Details of Retail Sales of Spirits (in Bulk Ltr)<br>(only Manufactured out of Maharashtra State)",
            'Spirit_Imported_Total' => "Details of Retail Sales of Spirits (in Bulk Ltr)<br>(Imported)",
        ];
        return view('retailSale.report', compact(
            'userName',
            'hotelName',
            'licenceNo',
            'address',
            'month',
            'year',
            'startDate',
            'endDate',
            'tables',
            'response',
        ));
    }
}
