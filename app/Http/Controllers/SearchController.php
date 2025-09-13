<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\SaleDetail;
use App\Models\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\GlobalItem;
use App\Models\MyItem;
use App\Helpers\StockHelper;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function p_autocomplete(Request $request)
    {
        $term = $request->input('term', 'ma');
        $hotelId = session('hotelId');
        $selectedDate = Carbon::parse($request->input('date', now()));

        $items = GlobalItem::query()
            ->where('isVisible', 1)
            ->whereHas('MyItems', function ($q) use ($hotelId) {
                $q->where('hotelId', $hotelId)
                    ->where('isVisible', 1);
            })
            ->with(['Type', 'Brand', 'Quality', 'GIDetails.MyItems'])
            ->when($term, function ($q) use ($term) {
                $q->where('gItemName', 'like', "%{$term}%")
                    ->orWhere('gItemId', $term);
            })
            ->get();

        $response = [];

        foreach ($items as $item) {

            $itemData = [
                'id' => $item->gItemId,
                'value' => $item->gItemName,
                'type' => $item->typeId,
                'typeName' => $item->Type->typeName ?? null,
                'brandName' => $item->Brand->brandName ?? null,
                'qualityName' => $item->Quality->qualityName ?? null,
                'extra' => ''
            ];

            $extraPieces = [];

            foreach ($item->GIDetails as $detail) {
                $giDetailId = $detail->giDetailId;
                $relation = $detail->relation ?? 1;

                // Get initial stock, purchaseRate, saleRate from MyItems relation
                $myItem = $detail->MyItems->first();
                $initialStock = $myItem->initialStock ?? 0;
                $purchaseRate = $myItem->purchaseRate ?? 0;
                $saleRate = $myItem->saleRate ?? 0;

                // Total Purchase from PurchaseDetail table
                $totalPurchase = PurchaseDetail::join('trn_purchase as P', 'P.pId', '=', 'trn_purchase_details.pId')
                    ->where('trn_purchase_details.hotelId', $hotelId)
                    ->where('trn_purchase_details.isVisible', 'Y')
                    ->whereDate('P.tpDate', '<=', $selectedDate)
                    ->where('trn_purchase_details.giDetailId', $giDetailId)
                    ->sum('trn_purchase_details.qty');

                // Total Sale from SaleDetail table
                $saleData = SaleDetail::join('trn_sale as S', 'S.sId', '=', 'trn_sale_details.sId')
                    ->where('trn_sale_details.hotelId', $hotelId)
                    ->where('trn_sale_details.isVisible', 'Y')
                    ->whereDate('trn_sale_details.Date', '<=', $selectedDate)
                    ->where('trn_sale_details.giDetailId', $giDetailId)
                    ->selectRaw('SUM(trn_sale_details.saleQty) as totalSale, SUM(trn_sale_details.freeQty) as totalFree')
                    ->first();

                $totalPurchasePeg = StockHelper::bottleToPeg($totalPurchase, $relation);
                $totalSalePeg = StockHelper::bottleToPeg(($saleData->totalSale ?? 0) + ($saleData->totalFree ?? 0), $relation);
                $initialStockPeg = StockHelper::bottleToPeg($initialStock, $relation);

                $openingStockPeg = ($totalPurchasePeg + $initialStockPeg) - $totalSalePeg;
                $openingStock = $openingStockPeg > 0
                    ? StockHelper::pegToBottle(round($openingStockPeg), $relation)
                    : 0;

                // Prepare the extra string in expected format
                $extraPieces[] = implode(':', [
                    $detail->sizeId,
                    $detail->PUnit->unitName ?? '',
                    $detail->SUnit->unitName ?? '',
                    $detail->Size->sizeML . 'ml' ?? '',
                    $purchaseRate,
                    $saleRate,
                    $relation,
                    $openingStock,
                    $giDetailId
                ]);
            }

            // Join extras with comma for JS
            $itemData['extra'] = implode(',', $extraPieces);
            $response[] = $itemData;
        }

        return response()->json([
            'success' => true,
            'GItem' => $response,
            'message' => 'Items fetched successfully!'
        ]);
    }

    public function getSupplier(Request $request)
    {
        $term = $request->input('term', '');

        $suppliers = Supplier::select('id', 'name')
            ->when($term, function ($query, $term) {
                $query->where('name', 'like', "%{$term}%");
            })
            ->limit(15)
            ->get();

        return response()->json([
            'success' => true,
            'Supplier' => $suppliers,
        ]);
    }

    public function checkTP(Request $request)
    {
        $check = Purchase::where('hotelId', session('hotelId'))
            ->where('tpNo', $request->gr_id)->select('tpNo', 'tpDate')->first();

        if ($check) {
            return response()->json([
                'success' => true,
                'data' => $check,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No record found',
            ]);
        }
    }


    public function getPData(Request $request)
    {
        $pId = $request->input('gr_id');
        $hotelId = session('hotelId');

        $response = ["GItem" => []];

        $purchaseDetails = PurchaseDetail::with([
            'GIDetails' => function ($q) use ($hotelId) {
                $q->where('isVisible', 1)
                    ->with([
                        'GlobalItem' => function ($q) {
                            $q->where('isVisible', 1)
                                ->with(
                                    'Type',
                                );
                        },
                        'SUnit',
                        'Size',
                        'MyItems'
                    ]);
            },
            // 'MyItem' => function ($q) use ($hotelId) {
            //     $q->where('hotelId', $hotelId)
            //         ->where('isVisible', 1);
            // }
        ])
            ->where('pId', $pId)
            ->where('isVisible', 1)
            ->get();

        foreach ($purchaseDetails as $pd) {
            $gid = $pd->GIDetails;

            $myItem = $gid->MyItems->firstWhere('hotelId', $hotelId);

            if (!$gid)
                continue;

            $GItem = [
                'id' => $gid->gItemId,
                'value' => $gid->GlobalItem->gItemName ?? '',
                'type' => $gid->GlobalItem->typeId ?? null,
                'typeName' => $gid->GlobalItem->Type->typeName ?? '',
                'Mfg' => $pd->mfg,
                'Batch' => $pd->batch,
            ];

            $extraArray = [];
            $extraArray[] = implode(':', [
                $gid->sizeId,
                'bottle',
                $gid->SUnit->unitName ?? '',
                $gid->Size->sizeML ?? '',
                $myItem->purchaseRate ?? 0, // From MyItem
                $myItem->saleRate ?? 0,     // From MyItem
                '1.00',
                $gid->relation ?? '',
                $pd->giDetailId,
                $pd->qty,
            ]);

            $GItem['extra'] = implode(',', $extraArray);
            $response['GItem'][] = $GItem;
        }

        return response()->json($response['GItem']);
        // return response()->json([$response['GItem'], 'data' => $purchaseDetails]);
    }




}
