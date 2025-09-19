<?php

namespace App\Http\Controllers;

use App\Models\DryDay;
use App\Models\GlobalItemDetail;
use App\Models\Hotel;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Sale;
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
                    ->where('trn_purchase_details.isVisible', 1)
                    ->whereDate('P.tpDate', '<=', $selectedDate)
                    ->where('trn_purchase_details.giDetailId', $giDetailId)
                    ->sum('trn_purchase_details.qty');

                // Total Sale from SaleDetail table
                $saleData = SaleDetail::join('trn_sale as S', 'S.sId', '=', 'trn_sale_details.sId')
                    ->where('trn_sale_details.hotelId', $hotelId)
                    ->where('trn_sale_details.isVisible', 1)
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

    public function getDryday(Request $request)
    {
        $request->validate([
            'ddate' => 'required|date',
        ]);

        $gi_date = Carbon::parse($request->ddate)->format('Y-m-d');

        $dryDays = DryDay::whereDate('eventDate', $gi_date)
            ->where('isVisible', 1)
            ->get();

        if ($dryDays->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No record found',
                'DryDays' => [],
            ]);
        }

        // Format the response
        $responseData = $dryDays->map(function ($day) {
            return [
                'Dry_Id' => $day->dryDayId,
                'Event_Name' => $day->eventName,
                'Event_Date' => Carbon::parse($day->eventDate)->format('d M Y'),
                'Added_On' => $day->created_at->format('d M Y H:i:s'),
                'Is_Visible' => $day->isVisible,
                'User_Id' => $day->modifyBy,
            ];
        });

        return response()->json([
            'success' => true,
            'DryDays' => $responseData,
        ]);
    }

    public function checkSales(Request $request)
    {
        $request->validate([
            'cdate' => 'required|date',
        ]);
        $hotelId = session('hotelId');
        $date = Carbon::parse($request->cdate)->format('Y-m-d');
        $exists = Sale::whereDate('date', $date)
            ->where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->exists();
        return response()->json([
            'success' => $exists
        ]);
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

    public function getItemStock(Request $request)
    {
        $gItemId = $request->get('m_id');
        // $gItemId = 1;
        $hotelId = session('hotelId');
        $selectedDate = $request->get('gi_date')
            ? date('Y-m-d', strtotime($request->get('gi_date')))
            : now()->toDateString();

        $response = [
            "GItem" => [],
            "data" => []
        ];

        // Fetch item with relations
        $gItem = GlobalItem::with(['type', 'brand', 'quality'])
            ->where('gItemId', $gItemId)
            ->where('isVisible', 1)
            ->first();

        if (!$gItem) {
            return response()->json(['error' => 'Item not found']);
        }

        $gItemData = [
            'gItemId' => $gItem->gItemId,
            'gItemName' => $gItem->gItemName,
            'typeId' => $gItem->typeId,
            'typeName' => $gItem->type->typeName ?? null,
            'brandName' => $gItem->brand->brandName ?? null,
            'qualityName' => $gItem->quality->qualityName ?? null,
            'Active' => $gItem->isActive,
            'GItemDetails' => []
        ];

        // Fetch item details
        $gItemDetails = GlobalItemDetail::with([
            'size:sizeId,sizeML',
            'PUnit:unitId,unitName',
            'SUnit:unitId,unitName'
        ])
            ->where('trn_global_item_detail.gItemId', $gItemId)
            ->where('trn_global_item_detail.isVisible', 1)
            ->whereHas('myItems', function ($q) use ($hotelId) {
                $q->where('hotelId', $hotelId)->where('isVisible', 1);
            })
            ->join('trn_sizes as s', 'trn_global_item_detail.sizeId', '=', 's.sizeId')
            ->orderByRaw("CAST(SUBSTRING(s.sizeML, 1, LOCATE(' ', s.sizeML) - 1) AS UNSIGNED) ASC")
            ->select('trn_global_item_detail.*')
            ->get();




        // dd($gItemDetails);


        foreach ($gItemDetails as $detail) {
            // $relation = $detail->Relation;
            $relation = $detail->relation > 0 ? $detail->relation : 1;

            $myItem = $detail->myItems()
                ->where('hotelId', $hotelId)
                ->where('isVisible', 1)
                ->first();

            $initialStock = $myItem->initialStock ?? 0;
            $saleRate = $myItem->saleRate ?? 0;

            // Purchases till selected date
            $purchases = PurchaseDetail::query()
                ->select(DB::raw("SUM(qty) as totalQty"))
                ->join('trn_purchase as P', 'P.pId', '=', 'trn_purchase_details.pId')
                ->where('trn_purchase_details.giDetailId', $detail->giDetailId)
                ->where('trn_purchase_details.hotelId', $hotelId)
                ->where('trn_purchase_details.isVisible', 1)
                ->whereDate('P.tpDate', '<=', $selectedDate)
                ->first();

            $totalPurchaseQty = $purchases->totalQty ?? 0;
            $totalPurchaseInPeg = StockHelper::bottleToPeg($totalPurchaseQty, $relation);
            $totalPurchaseBottle = StockHelper::pegToBottle($totalPurchaseInPeg, $relation);

            // Sales till selected date
            $sales = SaleDetail::query()
                ->select(DB::raw("SUM(freeQty) as totalFree, SUM(saleQty) as totalSale"))
                ->join('trn_sale as S', 'S.sId', '=', 'trn_sale_details.sId')
                ->where('trn_sale_details.giDetailId', $detail->giDetailId)
                ->where('trn_sale_details.hotelId', $hotelId)
                ->where('trn_sale_details.isVisible', 1)
                ->whereDate('S.date', '<=', $selectedDate)
                ->first();

            $totalFreeQty = $sales->totalFree ?? 0;
            $totalSaleQty = $sales->totalSale ?? 0;

            $totalSaleInPeg = StockHelper::bottleToPeg($totalFreeQty + $totalSaleQty, $relation);
            $totalSaleBottle = StockHelper::pegToBottle($totalSaleInPeg, $relation);

            // Opening stock
            $initialStockPeg = StockHelper::bottleToPeg($initialStock, $relation);
            $openingStockPeg = ($initialStockPeg + $totalPurchaseInPeg) - $totalSaleInPeg;
            $openingStockBottle = StockHelper::pegToBottle(round($openingStockPeg), $relation);


            // dd($detail->PUnit->unitName);

            $detailData = [
                'GI_Detail_Id' => $detail->giDetailId,
                'Size_Id' => $detail->sizeId,
                'Size_Name' => $detail->sizeML,
                'Purchase_Unit_Name' => $detail->PUnit->unitName ?? null,
                'Sale_Unit_Name' => $detail->SUnit->unitName ?? null,
                'SaleRate' => $saleRate,
                'Initial_Stock' => $initialStock,
                'Relation' => $relation,
                'totalP' => $totalPurchaseBottle,
                'totalS' => $totalSaleBottle,
                'Stock' => $openingStockBottle
            ];

            $gItemData['GItemDetails'][] = $detailData;

            $response["data"][] = [
                'id' => $gItem->gItemId,
                'name' => $gItem->gItemName,
                'type' => $gItem->typeId,
                'typeName' => $gItem->type->typeName ?? null,
                'gid' => $detail->giDetailId,
                'sid' => $detail->sizeId,
                'runit' => $detail->PUnit->unitName ?? null,
                'iunit' => $detail->SUnit->unitName ?? null,
                'irate' => $saleRate,
                'Initial_Stock' => $initialStock,
                'Relation' => $relation,
                'stock' => $openingStockBottle,
                'cstock' => $openingStockBottle,
            ];
        }

        $response["GItem"][] = $gItemData;

        return response()->json($response["data"]);
    }

    public function getSData(Request $request)
    {
        $sId = $request->input('sId');
        $hotelId = session('hotelId');
        $selectedDate = $request->input('gi_date')
            ? Carbon::parse($request->input('gi_date'))->format('Y-m-d')
            : Carbon::now()->format('Y-m-d');

        $response = ["GItem" => []];

        $saleDetails = SaleDetail::with([
            'GIDetails' => function ($q) use ($hotelId) {
                $q->where('isVisible', 1)
                    ->with([
                        'GlobalItem' => function ($q) {
                            $q->where('isVisible', 1)->with('Type');
                        },
                        'SUnit',
                        'PUnit',
                        'Size',
                        'MyItems' => function ($q) use ($hotelId) {
                            $q->where('hotelId', $hotelId)
                                ->where('isVisible', 1);
                        }
                    ]);
            }
        ])
            ->where('sId', $sId)
            ->where('isVisible', 1)
            ->get();

        foreach ($saleDetails as $sd) {
            $gid = $sd->GIDetails;
            if (!$gid)
                continue;

            $myItem = $gid->MyItems->firstWhere('hotelId', $hotelId);
            $relation = (float) ($gid->relation ?? 0);
            $initialStock = $myItem->opStock ?? 0;


            $totalPurchase = PurchaseDetail::where('giDetailId', $gid->giDetailId)
                ->whereHas('Purchase', function ($q) use ($selectedDate) {
                    $q->where('tpDate', '<=', $selectedDate);
                })
                ->where('hotelId', $hotelId)
                ->where('isVisible', 1)
                ->sum('qty');

            $totalPurchasePeg = StockHelper::bottleToPeg($totalPurchase, $relation);


            $sales = SaleDetail::where('giDetailId', $gid->giDetailId)
                ->where('hotelId', $hotelId)
                ->where('isVisible', 1)
                ->whereDate('date', '<=', $selectedDate)
                ->get(['freeQty', 'saleQty']);

            $totalSalePeg = 0;
            foreach ($sales as $s) {
                $freePeg = StockHelper::bottleToPeg($s->freeQty, $relation);
                $salePeg = StockHelper::bottleToPeg($s->saleQty, $relation);
                $totalSalePeg += ($freePeg + $salePeg);
            }


            $initialStockPeg = StockHelper::bottleToPeg($initialStock, $relation);
            $openingStockPeg = ($totalPurchasePeg + $initialStockPeg) - $totalSalePeg;

            $openingStock = $openingStockPeg > 0
                ? StockHelper::pegtobottle(round($openingStockPeg), $relation)
                : 0;


            $GItem = [
                'id' => $gid->gItemId,
                'value' => $gid->GlobalItem->gItemName ?? '',
                'type' => $gid->GlobalItem->typeId ?? null,
                'typeName' => $gid->GlobalItem->Type->typeName ?? '',
                'FreeQty' => $sd->freeQty,
                'SaleQty' => $sd->saleQty,
            ];

            $extraArray = [];
            $extraArray[] = implode(':', [
                $gid->sizeId,
                'bottle',
                $gid->SUnit->unitName ?? '',
                $gid->Size->sizeML ?? '',
                $myItem->purchaseRate ?? 0,
                $myItem->saleRate ?? 0,
                '1.00',
                $relation,
                $openingStock,
                $sd->giDetailId,
                $sd->freeQty,
                $sd->saleQty,
            ]);

            $GItem['extra'] = implode(',', $extraArray);
            $response['GItem'][] = $GItem;
        }

        return response()->json($response['GItem']);
    }




    public function showHistory(Request $request)
    {
        $hotelId = session('hotelId');
        $mId = $request->query('m_id');
        $mSid = $request->query('m_sid');
        $date = $request->query('date') ? Carbon::parse($request->query('date')) : Carbon::now();

        $response = ['Details' => []];

        $itemDetail = GlobalItemDetail::with(['Size', 'PUnit', 'SUnit', 'MyItems', 'GlobalItem'])
            ->where('gItemId', $mId)
            ->where('sizeId', $mSid)
            ->where('isVisible', 1)
            ->first();

        if (!$itemDetail) {
            // return response()->json(['success' => false, 'message' => 'Item not found']);
            return view('sale.history');
        }

        $relation = $itemDetail->relation ?? 1;
        $giDetailId = $itemDetail->giDetailId;

        // dd($itemDetail);



        $myItem = $itemDetail->MyItems->first();
        $initialStock = $myItem->initialStock ?? 0;



        // Purchase Details
        $purchaseDetails = PurchaseDetail::with('purchase')
            ->where('giDetailId', $giDetailId)
            ->where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->whereHas('purchase', function ($q) use ($date) {
                $q->whereDate('tpDate', '<=', $date);
            })
            ->get();

        $totalP = 0;
        $PDetails = [];
        foreach ($purchaseDetails as $pd) {
            $qtyPeg = StockHelper::bottleToPeg($pd->qty, $relation);
            $totalP += $qtyPeg;

            $PDetails[] = (object) [
                'P_Id' => $pd->pId,
                'PD_Id' => $pd->pdId,
                'TP_Date' => $pd->purchase->tpDate ?? null,
                'TP_No' => $pd->purchase->tpNo ?? null,
                'Supplier' => $pd->purchase->supplier ?? null,
                'Rate' => $pd->rate,
                'Qty' => $pd->qty,
            ];
        }

        // Sale Details
        $saleDetails = SaleDetail::where('giDetailId', $giDetailId)
            ->where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->whereDate('Date', '<=', $date)
            ->get();

        $totalS = 0;
        $totalFreeQty = 0;
        $totalSaleQty = 0;




        $SDetails = [];

        foreach ($saleDetails as $sd) {
            $freePeg = StockHelper::bottleToPeg($sd->freeQty, $relation);
            $salePeg = StockHelper::bottleToPeg($sd->saleQty, $relation);

            $totalS += $salePeg;
            $totalFreeQty += $freePeg;
            $totalSaleQty += $salePeg;

            $SDetails[] = (object) [
                'Sale_Id' => $sd->saleId,
                'S_Id' => $sd->sId,
                'Size_Id' => $sd->sizeId,
                'FreeQty' => $sd->freeQty,
                'SaleQty' => $sd->saleQty,
                'Amount' => $sd->amount,
                'SaleRate' => $sd->saleRate,
                'Date' => $sd->date,
                'Hotel_Id' => $sd->hotelId,
            ];
        }

        $totalPurchaseBottle = StockHelper::pegToBottle($totalP, $relation);
        $totalSaleBottle = StockHelper::pegToBottle($totalS, $relation);
        $initialStockPeg = StockHelper::bottleToPeg($initialStock, $relation);
        $totalPurchasePeg = StockHelper::bottleToPeg($totalPurchaseBottle, $relation);
        $totalSalePeg = StockHelper::bottleToPeg($totalSaleBottle, $relation);

        $openingStockPeg = ($totalPurchasePeg + $initialStockPeg) - $totalSalePeg;
        $openingStock = StockHelper::pegToBottle(round($openingStockPeg), $relation);

        $data = (object) [
            'giDetailId' => $itemDetail->giDetailId,
            'gItemName' => $itemDetail->GlobalItem->gItemName,
            'sizeName' => $itemDetail->size->sizeML,
            'PU_Name' => $itemDetail->PUnit->unitName,
            'SU_Name' => $itemDetail->SUnit->unitName,
            'Initial_Stock' => $initialStock,
            'Relation' => $itemDetail->relation,
            'Opening_Stock' => $openingStock,
            'totalPurchaseBottle' => $totalPurchaseBottle,
            'totalSaleBottle' => $totalSaleBottle,
            'totalFreeQty' => $totalFreeQty,
            'totalSaleQty' => $totalSaleQty,
            'totalS' => $totalS,
        ];

        return view('sale.history', compact('data', 'PDetails', 'SDetails'));
    }
}
