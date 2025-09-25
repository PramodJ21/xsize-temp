<?php

namespace App\Http\Controllers;

use App\Helpers\StockHelper;
use App\Models\GlobalItemDetail;
use App\Models\Hotel;
use App\Models\MyItem;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\SaleDetail;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FLR4Controller extends Controller
{
    public function index()
    {
        return view('flr4.index');
    }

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

        $categories = [
            "Spirit_Imported",
            "Spirit_Indian",
            "Wine_Imported",
            "Wine_Indian",
            "Fermented_Imported",
            "Fermented_Indian",
            "Mild_Imported",
            "Mild_Indian"
        ];

        $types = ['OpStock', 'Purchase', 'Total', 'Sale', 'ClStock'];

        // Initialize $Details array
        $Details = [];
        foreach ($categories as $cat) {
            foreach ($types as $typeName) {
                $Details["{$cat}_{$typeName}"] = [];
            }
        }

        $myMultiArray = [
            ["Spirit_Imported_Sizes", 1, 2, "Spirit_Imported_OpStock", "Spirit_Imported_Purchase", "Spirit_Imported_Total", "Spirit_Imported_Sale", "Spirit_Imported_ClStock"],
            ["Spirit_Indian_Sizes", 1, 1, "Spirit_Indian_OpStock", "Spirit_Indian_Purchase", "Spirit_Indian_Total", "Spirit_Indian_Sale", "Spirit_Indian_ClStock"],
            ["Wine_Imported_Sizes", 2, 2, "Wine_Imported_OpStock", "Wine_Imported_Purchase", "Wine_Imported_Total", "Wine_Imported_Sale", "Wine_Imported_ClStock"],
            ["Wine_Indian_Sizes", 2, 1, "Wine_Indian_OpStock", "Wine_Indian_Purchase", "Wine_Indian_Total", "Wine_Indian_Sale", "Wine_Indian_ClStock"],
            ["Fermented_Imported_Sizes", 3, 2, "Fermented_Imported_OpStock", "Fermented_Imported_Purchase", "Fermented_Imported_Total", "Fermented_Imported_Sale", "Fermented_Imported_ClStock"],
            ["Fermented_Indian_Sizes", 3, 1, "Fermented_Indian_OpStock", "Fermented_Indian_Purchase", "Fermented_Indian_Total", "Fermented_Indian_Sale", "Fermented_Indian_ClStock"],
            ["Mild_Imported_Sizes", 4, 2, "Mild_Imported_OpStock", "Mild_Imported_Purchase", "Mild_Imported_Total", "Mild_Imported_Sale", "Mild_Imported_ClStock"],
            ["Mild_Indian_Sizes", 4, 1, "Mild_Indian_OpStock", "Mild_Indian_Purchase", "Mild_Indian_Total", "Mild_Indian_Sale", "Mild_Indian_ClStock"]
        ];

        $allSizes = GlobalItemDetail::with(['Size', 'GlobalItem', 'MyItems'])
            ->whereHas('MyItems', fn($q) => $q->where('hotelId', $hotelId)->where('isVisible', 1))
            ->where('isVisible', 1)
            ->get()
            ->groupBy(fn($gid) => $gid->GlobalItem->typeId . '_' . $gid->GlobalItem->qualityId);

        $response = [];

        $allMyItems = MyItem::where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->get()
            ->groupBy('giDetailId');

        $allPurchases = PurchaseDetail::whereHas('purchase', fn($q) => $q->where('hotelId', $hotelId)
            ->whereBetween('tpDate', [$startDate, $endDate])
            ->where('isVisible', 1))
            ->get()
            ->groupBy('giDetailId');

        $allSales = SaleDetail::where('hotelId', $hotelId)
            ->whereBetween('date', [$startDate, $endDate])
            ->where('isVisible', 1)
            ->get()
            ->groupBy('giDetailId');


        foreach ($myMultiArray as $array) {
            [$responseKey, $typeId, $qualityId, $D_Opening, $D_Purchase, $D_Total, $D_Sales, $D_Closing] = $array;

            $sizesCollection = $allSizes[$typeId . '_' . $qualityId] ?? collect();

            // Robust filtering
            $validSizes = $sizesCollection
                ->filter(function ($gid) use ($typeId, $qualityId) {
                    // Only sizes matching current typeId + qualityId
                    if (($gid->GlobalItem->typeId ?? null) != $typeId)
                        return false;
                    if (($gid->GlobalItem->qualityId ?? null) != $qualityId)
                        return false;

                    // Optionally: filter out absurd sizes
                    $sizeML = (int) $gid->Size->sizeML;
                    if ($sizeML <= 0 || $sizeML > 2000)
                        return false;

                    return true;
                })
                ->unique('sizeId') // Only one per size
                ->map(fn($gid) => [
                    'Size_Id' => $gid->sizeId,
                    'GI_Detail_Id' => $gid->giDetailId,
                    'Size_Name' => $gid->Size->sizeML,
                    'Relation' => $gid->relation ?? 1
                ])
                ->sortByDesc(fn($item) => (int) filter_var($item['Size_Name'], FILTER_SANITIZE_NUMBER_INT))
                ->values()
                ->toArray();

            $response[$responseKey] = $validSizes;

            foreach ($validSizes as $size) {
                $gidDetailId = $size['GI_Detail_Id'];
                $sizeId = $size['Size_Id'];
                $relation = $size['Relation'];

                $initialStock = $allMyItems[$gidDetailId] ?? collect();
                $initialStockSum = $initialStock->sum(fn($rec) => StockHelper::bottleToPeg($rec->initialStock, $relation));

                $totalPurchase = $allPurchases[$gidDetailId] ?? collect();
                $totalPurchaseSum = $totalPurchase->sum(fn($pr) => StockHelper::bottleToPeg($pr->qty, $relation));

                $totalSale = $allSales[$gidDetailId] ?? collect();
                $totalSaleSum = $totalSale->sum(fn($sr) => StockHelper::bottleToPeg($sr->saleQty, $relation));

                $totalQty = $initialStockSum + $totalPurchaseSum - $totalSaleSum;

                $stockData = [
                    'Size_Id' => $sizeId,
                    'Opening_Stock' => StockHelper::pegToBottle($initialStockSum, $relation),
                    'Total_Purchase_Bottle' => StockHelper::pegToBottle($totalPurchaseSum, $relation),
                    'Total_Sale_Bottle' => StockHelper::pegToBottle($totalSaleSum, $relation),
                    'Total_Total_Bottle' => StockHelper::pegToBottle($totalQty, $relation),
                    'Closing_Stock' => StockHelper::pegToBottle($totalQty, $relation),
                ];

                $Details[$D_Opening][$sizeId] = $stockData;
                $Details[$D_Purchase][$sizeId] = $stockData;
                $Details[$D_Total][$sizeId] = $stockData;
                $Details[$D_Sales][$sizeId] = $stockData;
                $Details[$D_Closing][$sizeId] = $stockData;
            }
        }


        $response['Details'] = $Details;
        // dd($response);


        return view('flr4.report', compact(
            'userName',
            'hotelName',
            'licenceNo',
            'address',
            'month',
            'year',
            'startDate',
            'endDate',
            'response',
            'Details'
        ));
    }




}
