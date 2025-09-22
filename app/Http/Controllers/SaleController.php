<?php

namespace App\Http\Controllers;

use App\Models\MyItem;
use App\Models\PurchaseDetail;
use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::with('ModifyBy')->forHotel()->where('isVisible', 1);

        $field = $request->input('field', 'sId');
        $search = $request->input('q');
        if ($search) {
            if ($field == 'sId') {
                $query->where('sId', $search);
            } elseif ($field == 'date') {
                $query->whereDate('date', Carbon::parse($search));
            }
        }

        $sale = $query->paginate(20)->withQueryString();
        // dd($sale);

        return view('sale.index', compact('sale', 'field', 'search'));
        // return view('sale.index');
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->userType == 'user') {
            $editDates = $user->editDays;
        } else {
            $editDates = 0;
        }
        $lastSaleDate = Sale::select('date')
            ->forHotel()
            ->orderBy('date', 'DESC')
            ->value('date');

        // $driyday = ;

        return view('sale.create', compact('editDates', 'lastSaleDate'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'totitem' => 'required|integer|min:1',
                'totamt' => 'required|numeric',
                'gi_date' => 'required|date',
                'hotelId' => 'required|integer',
                'dataStr' => 'required|array',
            ]);

            $userId = auth()->id();
            $hotelId = $request->hotelId;
            $amount = (float) $request->totamt;
            $rowCount = (int) $request->totitem;
            $saleDate = Carbon::parse($request->gi_date)->format('Y-m-d');

            $now = Carbon::now();
            $nowPlus5 = $now->copy()->addSeconds(5);

            $existing = Sale::where('hotelId', $hotelId)
                ->whereBetween('created_at', [$now, $nowPlus5])
                ->where('isVisible', 1)
                ->latest('sId')
                ->first();

            if (!$existing) {
                $sale = Sale::create([
                    'hotelId' => $hotelId,
                    'date' => $saleDate,
                    'amount' => $amount,
                    'modifyBy' => $userId,

                ]);

                foreach ($request->dataStr as $row) {
                    $data = explode(':', $row);

                    if (count($data) >= 9) {
                        SaleDetail::create([
                            'sId' => $sale->sId,
                            'date' => $saleDate,
                            'giDetailId' => $data[0],
                            'sizeId' => $data[2],
                            'freeQty' => $data[6],
                            'saleQty' => $data[7],
                            'amount' => $data[8],
                            'hotelId' => $hotelId,
                            'modifyBy' => $userId,

                        ]);
                    }
                }
            }

            return redirect()->route('sale')->with('msg', 'Item Inserted Successfully');

        } catch (ValidationException $ve) {
            // validation errors
            return redirect()->back()->withErrors($ve->errors())->withInput();

        } catch (\Exception $e) {
            // any other error
            return redirect()->route('sale')->with('msg', 'Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $sId = $id;
        $user = auth()->user();

        $getdata = Sale::findOrFail($id);
        $date = $getdata->date;
        if ($user->userType == 'user') {
            $editDates = $user->editDays;
        } else {
            $editDates = 0;
        }

        $lastSaleDate = Sale::select('date')
            ->forHotel()
            ->orderBy('date', 'DESC')
            ->value('date');


        return view('sale.edit', compact(
            'sId',
            'date',
            'editDates',
            'lastSaleDate'
        ));
    }

    public function update(Request $request, $sId)
    {
        $request->validate([
            'totitem' => 'required|integer|min:1',
            'totamt' => 'required|numeric',
            'gi_date' => 'required|date',
            'dataStr' => 'required|array',
            'hotelId' => 'required|integer',

        ]);

        $userId = auth()->id();
        $hotelId = $request->hotelId;
        $saleDate = Carbon::parse($request->gi_date)->format('Y-m-d');
        $amount = (float) $request->totamt;
        $rowCount = (int) $request->totitem;
        try {
            $sale = Sale::findOrFail($sId);
            $sale->update([
                'date' => $saleDate,
                'amount' => $amount,
                'modifyBy' => $userId,
            ]);

            SaleDetail::where('sId', $sId)
                ->where('hotelId', $hotelId)
                ->update(['isVisible' => 0]);

            foreach ($request->dataStr as $row) {
                $data = explode(':', $row);

                if (count($data) >= 9) {
                    SaleDetail::create([
                        'sId' => $sId,
                        'date' => $saleDate,
                        'giDetailId' => $data[0],
                        'sizeId' => $data[2],
                        'freeQty' => $data[6],
                        'saleQty' => $data[7],
                        'amount' => $data[8],
                        'hotelId' => $hotelId,
                    ]);
                }
            }

            return redirect()->route('sale')
                ->with('msg', 'Item Updated Successfully');

        } catch (\Exception $e) {
            return redirect()->route('sale')
                ->with('msg', 'Error: ' . $e->getMessage());
        }
    }

    public function delete(Request $request)
    {
        $sale = Sale::where('sId', $request->id)->first();

        if (!$sale) {
            return response()->json(['success' => false, 'errors' => 'Item not found']);
        }
        $sale->isVisible = 0;
        $sale->save();
        SaleDetail::where('sId', $request->id)
            ->update(['isVisible' => 0]);

        return response()->json(['success' => true, 'message' => 'Item deleted successfully']);
    }

    public function bulks()
    {
        return view('sale.bulkUpload');
    }

    public function getSale(Request $request)
    {
        $hotelId = session('hotelId');
        $saleDate = $request->input('saleDate')
            ? Carbon::parse($request->input('saleDate'))->toDateString()
            : Carbon::today()->toDateString();

        // Opening Purchases
        $openingPurchases = PurchaseDetail::where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->whereHas('GIDetails', fn($q) => $q->where('isVisible', 1))
            ->whereHas('Purchase', fn($q) => $q->where('isVisible', 1)->where('tpDate', '<', $saleDate))
            ->select('giDetailId', DB::raw('SUM(Qty) as OpeningPurchaseQty'))
            ->groupBy('giDetailId')
            ->pluck('OpeningPurchaseQty', 'giDetailId');

        // dd($openingPurchases);

        // Opening Sales
        $openingSales = SaleDetail::where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->whereHas('GIDetails', fn($q) => $q->where('isVisible', 1))
            ->where('date', '<', $saleDate)
            ->select('giDetailId', DB::raw('SUM(saleQty) as OpeningSaleQty'))
            ->groupBy('giDetailId')
            ->pluck('OpeningSaleQty', 'giDetailId');

        // dd($openingSales);

        // Daily Sales
        $dailySales = SaleDetail::where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->where('Date', $saleDate)
            ->select('giDetailId', DB::raw('SUM(saleQty) as SaleQty'))
            ->groupBy('giDetailId')
            ->pluck('saleQty', 'giDetailId');

        // dd($dailySales);

        // Final Stock Calculation
        $items = MyItem::with(['GIDetails.GlobalItem', 'GIDetails.Size'])
            ->where('hotelId', $hotelId)
            ->where('isVisible', 1)
            ->whereHas('GIDetails', function ($q) {
                $q->where('isVisible', 1)
                    ->whereHas('GlobalItem', function ($q2) {
                        $q2->whereIn('typeId', [1, 2, 3, 4]);
                    });
            })
            ->get()
            // dd($items);
            ->map(function ($item) use ($openingPurchases, $openingSales, $dailySales) {
                $relation = $item->GIDetails->relation ?? 1;
                $opStock = floor($item->initialStock)
                    + ($openingPurchases[$item->giDetailId] ?? 0)
                    - ($openingSales[$item->giDetailId] ?? 0);

                $opStock = $this->checkDecimalRelation($opStock, $relation);

                return [
                    'GI_Detail_Id' => $item->giDetailId,
                    'saleDate' => now()->toDateString(),
                    'SCM_Code' => $item->GIDetails->scmCode,
                    'GItem_Name' => $item->GIDetails->GlobalItem->gItemName,
                    'Size_Name' => $item->GIDetails->Size->sizeML ?? null,
                    'OpStock' => $opStock,
                    'SaleQty' => $dailySales[$item->giDetailId] ?? 0,
                ];
            })
            ->filter(fn($row) => $row['OpStock'] > 0)
            ->sortBy('GItem_Name')
            ->values();

        // dd($items);

        return response()->json($items);
    }

    private function checkDecimalRelation($value, $relation)
    {
        $integerPart = floor($value);
        $decimalPart = $value - $integerPart;

        if ($relation != 1 && $relation != 0) {
            $modifiedDecimal = $decimalPart / (100 / $relation);
        } elseif ($relation == 1) {
            $modifiedDecimal = $decimalPart;
        } else {
            $modifiedDecimal = 0;
        }

        return $integerPart + round($modifiedDecimal, 2);
    }

    public function processExcel(Request $request)
    {
        $hotelId = session('hotelId');
        $saleDate = $request->input('saleDate')
            ? date('Y-m-d', strtotime($request->input('saleDate')))
            : date('Y-m-d');

        // Check if sale already exists
        if (
            Sale::where('hotelId', $hotelId)
                ->where('Date', $saleDate)
                ->where('isVisible', 1)
                ->exists()
        ) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Sale on this day already present.'
            ]);
        }

        // Validate file
        $file = $request->file('excelFile');
        if (!$file || !in_array(strtolower($file->getClientOriginalExtension()), ['xls', 'xlsx'])) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Only .xls/.xlsx files allowed.'
            ]);
        }

        // Load spreadsheet
        $spreadsheet = IOFactory::load($file->getPathname());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        // Skip header row and process data using collection
        $excelData = collect($rows)
            ->slice(1)
            ->map(function ($row) use ($hotelId, $saleDate) {
                $gidId = trim($row['A'] ?? '');
                $opStock = floatval($row['F'] ?? 0);
                $saleQty = floatval($row['G'] ?? 0);

                if (!$gidId)
                    return null;

                $item = [
                    'GI_Detail_Id' => $gidId,
                    'saleDate' => $row['B'] ?? '',
                    'scmCode' => $row['C'] ?? '',
                    'GItem_Name' => $row['D'] ?? '',
                    'Size_Name' => $row['E'] ?? '',
                    'OpStock' => $opStock,
                    'SaleQty' => $saleQty,
                    'isFound' => 'N',
                    'MyItem_Id' => null,
                    'Size_Id' => null
                ];

                // Validate SaleQty
                if ($saleQty <= 0 || $saleQty > $opStock) {
                    $item['error'] = 'Invalid Sale Quantity';
                    return $item;
                }

                // Find MyItem using Eloquent
                $myItem = MyItem::with('GIDetails')
                    ->where('hotelId', $hotelId)
                    ->where('giDetailId', $gidId)
                    ->where('isVisible', 1)
                    ->whereHas('GIDetails', fn($q) => $q->where('isVisible', 1))
                    ->first();

                if ($myItem) {
                    $item['MyItem_Id'] = $myItem->myItemId;
                    $item['Size_Id'] = $myItem->GIDetails->sizeId ?? null;
                    $item['SaleRate'] = $myItem->saleRate;
                    $item['PurchaseRate'] = $myItem->purchaseRate;
                    $item['GItem_Id'] = $myItem->gItemId;
                    $item['isFound'] = 'Y';
                }

                return $item;
            })
            ->filter()
            ->values();

        return response()->json([
            'success' => true,
            'data' => $excelData,
            'message' => 'Excel processed successfully.'
        ]);
    }





}
