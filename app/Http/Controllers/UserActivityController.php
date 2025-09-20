<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Sale;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserActivityController extends Controller
{
    public function index()
    {
        $admin = Auth::user();
        if ($admin->userType === 'admin') {
            $users = User::with(['parentAdmin', 'roles'])
                ->where('userType', 'user')
                ->where('parent_id', $admin->id)
                ->latest('id')
                ->paginate(10);
        } elseif ($admin->userType === 'superAdmin') {
            $users = User::with(['parentAdmin', 'roles'])
                ->where('userType', 'user')
                ->latest('id')
                ->paginate(10);
        }


        return view('userActivity.index', compact('users'));
    }

    public function report(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'user_id' => 'required|integer',
            'Start_Date' => 'required|string',
            'End_Date' => 'required|string',
        ]);

        $userId = $request->input('user_id');
        $startDateInput = $request->input('Start_Date');
        $endDateInput = $request->input('End_Date');

        // Parse dates
        $startDate = Carbon::createFromFormat('d-M-Y', $startDateInput)->startOfDay();
        $endDate = Carbon::createFromFormat('d-M-Y', $endDateInput)->endOfDay();
        $user = User::find($userId);

        // Get Purchases
        $purchases = Purchase::with('Hotel', 'ModifyBy')
            ->where('modifyBy', $userId)
            ->where('isVisible', 1)
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->get()
            ->map(function ($purchase) {
                return [
                    'ID' => $purchase->pId,
                    'Modify_On' => $purchase->updated_at,
                    'Hotel_Name' => $purchase->Hotel->hotelName ?? '',
                    'Type' => 'Purchase',
                    'weight' => $purchase->PDetails ? $purchase->PDetails->count() : 0,
                ];
            });
        // dd($user);

        // Get Sales
        $sales = Sale::with('Hotel', 'ModifyBy', 'SDetails')
            ->where('modifyBy', $userId)
            ->where('isVisible', 1)
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->get()
            ->map(function ($sale) {
                return [
                    'ID' => $sale->sId,
                    'Modify_On' => $sale->updated_at,
                    'Hotel_Name' => $sale->Hotel->hotelName ?? '',
                    'Type' => 'Sale',
                    'weight' => $sale->SDetails ? $sale->SDetails->count() : 0,
                ];
            });

        // Get MyItems
        // $myItems = MyItem::with('GItem', 'GIDetails', 'ModifyBy')
        //     ->where('modifyBy', $userId)
        //     ->where('isVisible', 1)
        //     ->whereBetween('updated_at', [$startDate, $endDate])
        //     ->get()
        //     ->map(function ($item) {
        //         return [
        //             'ID' => $item->myItemId,
        //             'Modify_On' => $item->updated_at,
        //             'Hotel_Name' => $item->hotelId, // if you want hotel name, join Hotel model
        //             'Type' => 'MyItem',
        //             'weight' => 1, // or any metric you want
        //         ];
        //     });

        // Merge all activities
        // $activities = $purchases->merge($sales)->merge($myItems)
        //     ->sortBy('Modify_On')
        //     ->values();

        $viewFile = 'User Activity';
        $hotelName = session('hotelName');
        $activities = $purchases->merge($sales)
            ->sortBy('Modify_On')
            ->values();

        // dd($activities);
        return view('userActivity.report', compact('user', 'activities', 'startDate', 'endDate', 'viewFile', 'hotelName', 'startDateInput', 'endDateInput'));

    }
}
