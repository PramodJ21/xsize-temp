<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $query = Sale::forHotel()->where('isVisible', 1);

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
        dd($request->all());
    }

    public function show(Sale $sale)
    {
        //
    }

    public function edit(Sale $sale)
    {
        //
    }

    public function update(Request $request, Sale $sale)
    {
        //
    }

    public function destroy(Sale $sale)
    {
        //
    }
}
