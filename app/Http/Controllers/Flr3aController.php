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
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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
        $startDate = Carbon::parse($request->Start_Date);
        $endDate = Carbon::parse($request->End_Date);

        if (!$hotelId) {
            return redirect()->back()->with('error', 'Hotel ID not found in session.');
        }

        $query = "Select * from (Select gitemName,typeId,qualityId,sizeML,relation,
            (select initialStock from trn_my_item where giDetailId = tgid.giDetailId) as initial_stock,
            (select coalesce(sum(qty),0) from trn_purchase_details where giDetailId = tgid.giDetailId
            and pId in (select pId from trn_purchase where tpDate < ?)) as initial_purchase,
            (select GROUP_CONCAT(saleQty) from trn_sale_details  where giDetailId = tgid.giDetailId 
            and sId in (select sId from trn_sale where date < ?)) as initial_sales,
            (select coalesce(sum(qty),0) from trn_purchase_details where giDetailId = tgid.giDetailId
            and pId in (select pId from trn_purchase where tpDate between ? and ?)) as total_purchase,
            (select GROUP_CONCAT(saleQty) from trn_sale_details  where giDetailId = tgid.giDetailId 
            and sId in (select sId from trn_sale where date between ? and ?)) as total_sales,
            (select coalesce(sum(qty),0) from trn_purchase_details where giDetailId = tgid.giDetailId
            and pId in (select pId from trn_purchase where tpDate < ?)) as after_purchase,
            (select GROUP_CONCAT(saleQty) from trn_sale_details  where giDetailId = tgid.giDetailId 
            and sId in (select sId from trn_sale where date < ?)) as after_sales
            from trn_global_item_detail tgid
            left join trn_global_item tgi on tgi.gitemId = tgid.gitemId
            left join trn_sizes ts on ts.sizeId = tgid.sizeId
            where tgid.giDetailId in (Select giDetailId from trn_my_item WHERE hotelId = ?)) t
            WHERE (t.initial_stock + t.total_purchase) <> 0
            order by t.typeId,t.qualityId,t.sizeML desc";

        // Execute the query with parameters
        $myItems = DB::select($query, [
            $startDate->format('Y-m-d'),
            $startDate->format('Y-m-d'),
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d'),
            $startDate->format('Y-m-d'),
            $endDate->format('Y-m-d'),
            $endDate->format('Y-m-d'),
            $endDate->format('Y-m-d'),
            $hotelId
        ]);

        $processedItems = collect($myItems)->map(function ($item) {
            // Convert the item to array for easier manipulation
            $itemArray = (array) $item;

            // Process initial_sales if needed (same logic)
            if (!empty($itemArray['initial_sales'])) {
                $salesValues = explode(',', $itemArray['initial_sales']);
                $relation = $itemArray['relation'];

                $totalSalesInPegs = 0;

                foreach ($salesValues as $saleValue) {
                    if (is_numeric(trim($saleValue))) {
                        $totalSalesInPegs += $this->bottleToPeg((float) trim($saleValue), $relation);
                    }
                }

                // Convert back to bottles
                $itemArray['initial_sales'] = $this->pegToBottle($totalSalesInPegs, $relation);
            }
            
            // Process total_sales if it exists and is not empty
            if (!empty($itemArray['total_sales'])) {
                $salesValues = explode(',', $itemArray['total_sales']);
                $relation = $itemArray['relation'];

                $totalSalesInPegs = 0;

                foreach ($salesValues as $saleValue) {
                    if (is_numeric(trim($saleValue))) {
                        $totalSalesInPegs += $this->bottleToPeg((float) trim($saleValue), $relation);
                    }
                }

                // Convert back to bottles
                $itemArray['total_sales'] = $this->pegToBottle($totalSalesInPegs, $relation);
            }

            if (!empty($itemArray['after_sales'])) {
                $salesValues = explode(',', $itemArray['after_sales']);
                $relation = $itemArray['relation'];

                $totalSalesInPegs = 0;

                foreach ($salesValues as $saleValue) {
                    if (is_numeric(trim($saleValue))) {
                        $totalSalesInPegs += $this->bottleToPeg((float) trim($saleValue), $relation);
                    }
                }

                // Convert back to bottles
                $itemArray['after_sales'] = $this->pegToBottle($totalSalesInPegs, $relation);
            }

            

            return (object) $itemArray;
        });

        // Convert to collection for easier handling
        $myItems = collect($processedItems);

        // Get all distinct sizes and sort them
        $distinctSizes = $myItems->pluck('sizeML')->unique()->sortdesc()->values();

        // dd($distinctSizes)->toarray();
        // Group items by name
        $groupedItems = $myItems->groupBy('gitemName');

        // Transform the data
        $transformedData = $groupedItems->map(function ($items, $itemName) use ($distinctSizes) {
            // Initialize arrays for each size
            $initialStockBySize = [];
            $totalPurchaseBySize = [];
            $totalSalesBySize = [];
            $totalClosingBySize = [];

            // Initialize all sizes with empty values
            foreach ($distinctSizes as $size) {
                $initialStockBySize[$size] = '';
                $totalPurchaseBySize[$size] = '';
                $totalSalesBySize[$size] = '';
                $totalClosingBySize[$size] = '';
            }

            // Fill data for existing sizes
            foreach ($items as $item) {
                $size = $item->sizeML;
                $initialStockBySize[$size] = $item->initial_stock;
                $totalPurchaseBySize[$size] = $item->total_purchase;
                $totalSalesBySize[$size] = $item->total_sales;
                $totalClosingBySize[$size] = $item->after_sales;
            }

            // Create the final array structure
            $result = [$itemName];

            // Add initial stock for each size
            foreach ($distinctSizes as $size) {
                $result[] = $initialStockBySize[$size];
            }

            // Add total purchase for each size
            foreach ($distinctSizes as $size) {
                $result[] = $totalPurchaseBySize[$size];
            }

            // Add total sales for each size
            foreach ($distinctSizes as $size) {
                $result[] = $totalSalesBySize[$size];
            }

            foreach ($distinctSizes as $size) {
                $result[] = $totalClosingBySize[$size];
            }

            return $result;
        })->values();

        dd($transformedData->toArray());
    }
    public static function bottleToPeg($opStock, $relation)
    {
        $opStockBtl = floor($opStock);
        $opStockPeg = ($opStock - $opStockBtl) * 100;
        $opStockBtlPeg = $opStockPeg + $opStockBtl * $relation;
        return $opStockBtlPeg;
    }

    public static function pegToBottle($opStockBtlPeg, $relation)
    {
        $opStockBottle = floor($opStockBtlPeg / $relation);
        $opStockPeg = ($opStockBtlPeg - $opStockBottle * $relation) / 100;
        $opStock = $opStockBottle + $opStockPeg;
        return $opStock;
    }
}
