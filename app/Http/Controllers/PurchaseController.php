<?php

namespace App\Http\Controllers;

use App\Models\GlobalItemDetail;
use App\Models\MyItem;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with('Supplier')->forHotel()->where('isVisible', 1);

        $field = $request->input('field', 'pId'); // default field
        $search = $request->input('q');

        if ($search) {
            if ($field == 'pId') {
                $query->where('pId', $search);
            } elseif ($field == 'tpdate') {
                $query->whereDate('tpDate', Carbon::parse($search));
            } elseif ($field == 'supplier') {
                $query->whereHas('Supplier', function ($q) use ($search) {
                    $q->where('name', 'like', "%$search%");
                });
            } elseif ($field == 'tpNo') {
                $query->where('tpNo', 'like', "%$search%");
            }
        }

        $pur = $query->paginate(20)->withQueryString();
        // dd($pur);

        return view('purchase.index', compact('pur', 'field', 'search'));
    }

    public function create()
    {
        $user = auth()->user();
        if ($user->userType == 'user') {
            $editDates = $user->editDays;
        } else {
            $editDates = 0;
        }
        $lastPurchaseDate = Purchase::select('tpDate')
            ->forHotel()
            ->orderBy('tpDate', 'DESC')
            ->value('tpDate');

        // $driyday = ;

        return view('purchase.create', compact('editDates', 'lastPurchaseDate'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'totitem' => 'required|integer',
            'gr_date' => 'required|date',
            'gr_tpno' => 'required|string',
            's_coname' => 'required|string',
            'Supp_Id' => 'required|string',
            'totamt' => 'required|numeric',
            'dataStr' => 'required|array',
            'hotelId' => 'required|integer',
        ]);

        $hotelId = $request->hotelId;
        $RowCount = $request->totitem;
        $TP_Date = date('Y-m-d', strtotime($request->gr_date));
        $TP_No = $request->gr_tpno;
        $Supplier = $request->Supp_Id;
        $Amount = $request->totamt;
        $dataStr = $request->dataStr;
        $userId = auth()->id();

        $now = now();


        $exists = Purchase::where('hotelId', $hotelId)
            ->where('tpNo', $TP_No)
            ->where('isVisible', 1)
            ->whereBetween('created_at', [$now->startOfDay(), $now->endOfDay()])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Purchase already exists for this TP_No today'
            ]);
        }

        $purchase = Purchase::create([
            'tpDate' => $TP_Date,
            'tpNo' => $TP_No,
            'supplierId' => $Supplier,
            'modifyBy' => $userId,
            'amount' => $Amount,
            'hotelId' => $hotelId,
        ]);

        for ($i = 0; $i < $RowCount; $i++) {
            $data = explode(':', $dataStr[$i]);

            $giDetailId = $data[0];
            // $Size_Id = $data[1];
            $Batch = $data[2];
            $Mfg = $data[3];
            $Rate = $data[4];
            $Qty = $data[5];
            // $ItemTotal = $data[6];
            $insert = $data[7] ?? null;
            $gItemId = $data[8] ?? null;

            PurchaseDetail::create([
                'pId' => $purchase->pId,
                // 'gItemId' => $gItemId,
                'giDetailId' => $giDetailId,
                'batch' => $Batch,
                'mfg' => $Mfg,
                'rate' => $Rate,
                'qty' => $Qty,
                'hotelId' => $hotelId,
                'modifyBy' => $userId,
            ]);

            if (!is_null($insert) && $insert == 1) {
                $details = GlobalItemDetail::where('gItemId', $gItemId)
                    ->where('isVisible', 1)
                    ->pluck('giDetailId');

                foreach ($details as $giDetailId1) {
                    $exists = MyItem::where('gItemId', $gItemId)
                        ->where('giDetailId', $giDetailId1)
                        ->where('hotelId', $hotelId)
                        ->where('isVisible', 1)
                        ->exists();

                    if (!$exists) {
                        MyItem::insert([
                            'gItemId' => $gItemId,
                            'giDetailId' => $giDetailId1,
                            'hotelId' => $hotelId,
                            'purchaseRate' => 0,
                            'saleRate' => 0,
                            'initialStock' => 0,
                            'modifyBy' => $userId,
                        ]);
                    }
                }
            }
        }

        return redirect()->route('purchase')
            ->with("success", "Item purchase stored successfully!");

    }

    public function edit($id)
    {
        $pId = $id;
        $user = auth()->user();

        $getdata = Purchase::findOrFail($id);
        $tpNo = $getdata->tpNo;
        $tpDate = $getdata->tpDate;
        if ($user->userType == 'user') {
            $editDates = $user->editDays;
        } else {
            $editDates = 0;
        }

        $lastPurchaseDate = Purchase::select('tpDate')
            ->forHotel()
            ->orderBy('tpDate', 'DESC')
            ->value('tpDate');


        return view('purchase.edit', compact(
            'pId',
            'tpNo',
            'tpDate',
            'editDates',
            'lastPurchaseDate'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'totitem' => 'required|integer',
            'gr_date' => 'required|date',
            'gr_tpno' => 'required|string',
            's_coname' => 'required|string',
            'Supp_Id' => 'required|string',
            'totamt' => 'required|numeric',
            'dataStr' => 'required|array',
        ]);

        $hotelId = session('hotelId');
        $RowCount = $request->totitem;
        $TP_Date = date('Y-m-d', strtotime($request->gr_date));
        $TP_No = $request->gr_tpno;
        $Supplier = $request->Supp_Id;
        $Amount = $request->totamt;
        $dataStr = $request->dataStr;
        $userId = auth()->id();

        $purchase = Purchase::findOrFail($id);
        $purchase->update([
            'tpDate' => $TP_Date,
            'tpNo' => $TP_No,
            'supplierId' => $Supplier,
            'modifyBy' => $userId,
            'amount' => $Amount,
            'hotelId' => $hotelId,
        ]);

        PurchaseDetail::where('pId', $purchase->pId)
            ->where('hotelId', $hotelId)
            ->update(['isVisible' => 0]);

        for ($i = 0; $i < $RowCount; $i++) {
            $data = explode(':', $dataStr[$i]);

            $giDetailId = $data[0];
            $Batch = $data[2];
            $Mfg = $data[3];
            $Rate = $data[4];
            $Qty = $data[5];
            $insert = $data[7] ?? null;
            $gItemId = $data[8] ?? null;

            PurchaseDetail::create([
                'pId' => $purchase->pId,
                'giDetailId' => $giDetailId,
                'batch' => $Batch,
                'mfg' => $Mfg,
                'rate' => $Rate,
                'qty' => $Qty,
                'hotelId' => $hotelId,
                'modifyBy' => $userId,
                'isVisible' => 1,
            ]);

            if (!is_null($insert) && $insert == 1) {
                $details = GlobalItemDetail::where('gItemId', $gItemId)
                    ->where('isVisible', 1)
                    ->pluck('giDetailId');

                foreach ($details as $giDetailId1) {
                    $exists = MyItem::where('gItemId', $gItemId)
                        ->where('giDetailId', $giDetailId1)
                        ->where('hotelId', $hotelId)
                        ->where('isVisible', 1)
                        ->exists();

                    if (!$exists) {
                        MyItem::insert([
                            'gItemId' => $gItemId,
                            'giDetailId' => $giDetailId1,
                            'hotelId' => $hotelId,
                            'purchaseRate' => 0,
                            'saleRate' => 0,
                            'initialStock' => 0,
                            'modifyBy' => $userId,
                        ]);
                    }
                }
            }
        }
        return redirect()->route('purchase')
            ->with("success", "Purchase updated successfully!");
    }

    public function delete(Request $request)
    {
        $purchase = Purchase::where('pId', $request->id)->first();

        if (!$purchase) {
            return response()->json(['success' => false, 'errors' => 'Item not found']);
        }
        $purchase->isVisible = 0;
        $purchase->save();
        PurchaseDetail::where('pId', $request->id)
            ->update(['isVisible' => 0]);

        return response()->json(['success' => true, 'message' => 'Item deleted successfully']);
    }
}
