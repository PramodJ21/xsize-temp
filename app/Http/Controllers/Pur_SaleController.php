<?php

namespace App\Http\Controllers;

use App\Helpers\StockHelper;
use App\Models\GlobalItemDetail;
use App\Models\Hotel;
use App\Models\Type;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Pur_SaleController extends Controller
{
    public function index()
    {
        return view('purchase_sale.index');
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
        $userName = Auth::user()->name;
        $hotelName = $hotel->hotelName;
        $licenceNo = $hotel->licenceNo;
        $address = $hotel->address;

        $response = [];

        // Get Types
        $types = Type::where('typeId', '!=', 7)
            ->orderBy('typeId')
            ->get();

        foreach ($types as $type) {
            $typeData = [
                'typeId' => $type->typeId,
                'typeName' => $type->typeName,
                'brands' => [],
            ];

            foreach ($type->brands as $brand) {
                $brandData = [
                    'brandId' => $brand->brandId,
                    'brandName' => $brand->brandName,
                    'item' => [],
                ];

                 $items = GlobalItemDetail::with(['Size', 'MyItems', 'PurchaseDetails', 'SaleDetails'])
                    ->whereHas('MyItems', function($q) use ($hotelId, $brand) {
                        $q->where('hotelId', $hotelId)
                          ->whereHas('GItem', function($q2) use ($brand) {
                              $q2->where('brandId', $brand->brandId);
                          });
                    })
                    ->where('isVisible', 1)
                    ->get();

                foreach ($items as $item) {
                    $relation = $item->relation;
                    $purchaseRate = $item->purchaseRate;
                    $saleRate = $item->saleRate;
                    
                    $Initial_Stock_Peg  = StockHelper::bottleToPeg($item->initialStock, $relation);

                    $Op_T_P_Peg = $item->PurchaseDetails()
                        ->whereHas('Purchase', function ($query) use ($startDate) {
                            $query->where('tpDate', '<', $startDate)
                                  ->where('isVisible', 1);
                        })
                        ->where('hotelId', $hotelId)
                        ->sum('qty');
                    $Op_T_P_Peg = StockHelper::bottleToPeg($Op_T_P_Peg, $relation);

                    $Op_T_S_Peg = $item->SaleDetails()
                        ->whereHas('Sale', function ($query) use ($startDate) {
                            $query->where('date', '<' , $startDate)
                                  ->where('isVisible', 1);
                        })
                        ->where('hotelId', $hotelId)
                        ->where('date', '<', $startDate)
                        ->where('isVisible', 1)
                        ->sum('saleQty');
                    $Op_T_S_Peg = StockHelper::bottleToPeg($Op_T_S_Peg, $relation);

                    $Op_Stock_Peg = $Initial_Stock_Peg + $Op_T_P_Peg - $Op_T_S_Peg;
                    $Op_Stock = StockHelper::pegToBottle($Op_Stock_Peg, $relation);
                    $Op_Amount = StockHelper::bottleToAmount($Op_Stock, $relation, $purchaseRate);

                    // Purchase between start and end date
                    $T_P_Peg = $item->purchaseDetails()
                        ->whereHas('Purchase', function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('tpDate', [$startDate, $endDate])
                                  ->where('isVisible', 1);
                        })
                        ->where('hotelId', $hotelId)
                        ->sum('qty');
                    $T_P_Peg = StockHelper::bottleToPeg($T_P_Peg, $relation);
                    $T_P_Btl = StockHelper::pegToBottle($T_P_Peg, $relation);
                    $T_P_Amount = StockHelper::bottleToAmount($T_P_Btl, $relation, $purchaseRate);
                    
                    // Sale between start and end date
                    $T_S_Peg = $item->saleDetails()
                        ->whereHas('Sale', function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('date', [$startDate, $endDate])
                                  ->where('isVisible', 1);
                        })
                        ->where('hotelId', $hotelId)
                        ->sum('saleQty');
                    $T_S_Peg = StockHelper::bottleToPeg($T_S_Peg, $relation);
                    $T_S_Btl = StockHelper::pegToBottle($T_S_Peg, $relation);
                    $T_S_Amount = StockHelper::bottleToAmount($T_S_Btl, $relation, $saleRate);
                    
                    // Closing Stock
                    $Cl_Stock_Peg = $Op_Stock_Peg + $T_P_Peg - $T_S_Peg;
                    $Cl_Stock = StockHelper::pegToBottle($Cl_Stock_Peg, $relation);
                    $Cl_Amount = StockHelper::bottleToAmount($Cl_Stock, $relation, $purchaseRate);

                    $myItem = $item->MyItems->first(); 

                    $brandData['item'][] = [
                        'GI_Detail_Id' => $item->giDetailId,
                        'GItem_Name' => $myItem?->GItem?->gItemName ?? 'N/A',
                        'Size_Id' => $item->sizeId,
                        'Size_Name' => $item->size->sizeML,
                        'Purchase_Rate' => $myItem?->purchaseRate,
                        'Sale_Rate' => $myItem?->saleRate,
                        'Op_Stock' => $Op_Stock,
                        'Op_Amount' => $Op_Amount,
                        'Total_Purchase' => $T_P_Btl,
                        'T_P_Amount' => $T_P_Amount,
                        'Total_Sale' => $T_S_Btl,
                        'T_S_Amount' => $T_S_Amount,
                        'Cl_Stock' => $Cl_Stock,
                        'Cl_Amount' => $Cl_Amount,
                    ];
                }
                $typeData['brands'][] = $brandData;
            }
            $response[] = $typeData;
        }

        // dd( $response);

        return view('purchase_sale.report', compact(
            'userName',
            'hotelName' ,
            'licenceNo' ,
            'address' ,
            'startDate' ,
            'endDate' ,
            'response' ,
          ));
    }
}
