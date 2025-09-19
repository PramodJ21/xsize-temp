<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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


    public function show(Sale $sale)
    {
        //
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

    public function destroy(Sale $sale)
    {
        //
    }
}
