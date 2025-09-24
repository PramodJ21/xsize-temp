<?php

namespace App\Http\Controllers;

use App\Helpers\StockHelper;
use App\Models\GlobalItemDetail;
use App\Models\Hotel;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TPAnalysisController extends Controller
{
    public function index()
    {
        return view('tpAnalysis.index');
    }

    public function report(Request $request)
    {
        $request->validate([
            'Start_Date' => 'required|date',
            'End_Date' => 'required|date|after_or_equal:Start_Date',
        ]);

        $startDate = Carbon::parse($request->Start_Date);
        $endDate = Carbon::parse($request->End_Date);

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

        $response = [
            "Spirit_Imported_Sizes" => [],
            "Spirit_Indian_Sizes" => [],
            "Wine_Imported_Sizes" => [],
            "Wine_Indian_Sizes" => [],
            "Fermented_Imported_Sizes" => [],
            "Fermented_Indian_Sizes" => [],
            "Mild_Imported_Sizes" => [],
            "Mild_Indian_Sizes" => [],
            "Details" => []
        ];

        $myMultiArray = [
            ["Spirit_Imported_Sizes", 1, 2, "Spirit_Imported_Purchase"],
            ["Spirit_Indian_Sizes", 1, 1, "Spirit_Indian_Purchase"],
            ["Wine_Imported_Sizes", 2, 2, "Wine_Imported_Purchase"],
            ["Wine_Indian_Sizes", 2, 1, "Wine_Indian_Purchase"],
            ["Fermented_Imported_Sizes", 3, 2, "Fermented_Imported_Purchase"],
            ["Fermented_Indian_Sizes", 3, 1, "Fermented_Indian_Purchase"],
            ["Mild_Imported_Sizes", 4, 2, "Mild_Imported_Purchase"],
            ["Mild_Indian_Sizes", 4, 1, "Mild_Indian_Purchase"]
        ];

        $k = 1;

        while ($startDate->lte($endDate)) {

            // Get purchases for this hotel & date having required typeIds
            $purchases = Purchase::with(['PDetails.GIDetails.GlobalItem'])
                ->where('hotelId', $hotelId)
                ->where('tpDate', $startDate)
                ->where('isVisible', 1)
                ->whereHas('PDetails.GIDetails.GlobalItem', fn($q) => $q->whereIn('typeId', [1, 2, 3, 4]))
                ->get();

            foreach ($purchases as $purchase) {

                $details = [
                    "TP_No" => $purchase->tpNo,
                    "Start_Date" => $startDate->format('Y-m-d'),
                    "Spirit_Imported_Purchase" => [],
                    "Spirit_Indian_Purchase" => [],
                    "Wine_Imported_Purchase" => [],
                    "Wine_Indian_Purchase" => [],
                    "Fermented_Imported_Purchase" => [],
                    "Fermented_Indian_Purchase" => [],
                    "Mild_Imported_Purchase" => [],
                    "Mild_Indian_Purchase" => [],
                ];

                foreach ($myMultiArray as [$responseKey, $typeId, $qualityId, $purchaseKey]) {

                    // Get sizes for this type & quality in hotel
                    $sizesQuery = GlobalItemDetail::with('Size')
                        ->whereHas('GlobalItem', fn($q) => $q->where('typeId', $typeId)->where('qualityId', $qualityId))
                        ->whereHas('MyItems', fn($q) => $q->where('hotelId', $hotelId))
                        ->where('isVisible', 1)
                        ->get()
                        ->sortByDesc(fn($gid) => (int) rtrim($gid->Size->sizeML, 'ml'));

                    $sizesAdded = [];

                    foreach ($sizesQuery as $gid) {

                        // Add size info once
                        if (!in_array($gid->sizeId, $sizesAdded)) {
                            if ($k == 1) {
                                $response[$responseKey][] = [
                                    'sizeId' => $gid->sizeId,
                                    'sizeName' => $gid->Size->sizeML
                                ];
                            }
                            $sizesAdded[] = $gid->sizeId;
                        }

                        // Filter purchase details already loaded for this purchase
                        // $purchaseDetails = $purchase->PDetails
                        //     ->filter(fn($d) => $d->giDetailId == $gid->giDetailId);

                        // $totalPurchasePeg = $purchaseDetails
                        //     ->sum(fn($d) => StockHelper::bottleToPeg($d->qty, $gid->relation));

                        // $totalPurchaseBottle = str_replace(',', '', StockHelper::pegToBottle($totalPurchasePeg, $gid->relation));

                        // $details[$purchaseKey][] = [
                        //     "Total_Purchase_Bottle" => $totalPurchaseBottle
                        // ];


                        $purchaseDetails = $purchase->PDetails
                            ->filter(fn($d) => $d->giDetailId == $gid->giDetailId);

                        $totalPurchasePeg = 0;

                        foreach ($purchaseDetails as $d) {
                            // Debug qty and relation
                            \Log::info("PurchaseDetail pdId={$d->pdId}, giDetailId={$d->giDetailId}, qty={$d->qty}, relation={$gid->relation}");

                            $totalPurchasePeg += StockHelper::bottleToPeg($d->qty, $gid->relation);
                        }

                        $totalPurchaseBottle = str_replace(',', '', StockHelper::pegToBottle($totalPurchasePeg, $gid->relation));

                        // Debug total
                        \Log::info("TP_No={$purchase->tpNo}, gidDetailId={$gid->giDetailId}, totalPurchasePeg={$totalPurchasePeg}, totalPurchaseBottle={$totalPurchaseBottle}");

                        $details[$purchaseKey][] = [
                            "Total_Purchase_Bottle" => $totalPurchaseBottle
                        ];

                    }
                }

                $k = 0;
                $response["Details"][] = $details;
            }

            $startDate->addDay();
        }


        $data = $response['Details'] ?? [];

        // dd(
        //     $data
        // );

        return view('tpAnalysis.report', compact(
            'userName',
            'hotelName',
            'licenceNo',
            'address',
            'startDate',
            'endDate',
            'response'
        ));
    }
}

