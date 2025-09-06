<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class ChangeCompanyController extends Controller
{


    public function index()
    {
        $userType = auth()->user()->userType;
        $hotels = Hotel::where('isVisible', 1);
        if ($userType == 'admin') {
            $hotels->where('adminId', auth()->user()->id);
        } elseif ($userType == 'user') {
            $hotels->where('adminId', auth()->user()->parent_id);
        }
        $hotels = $hotels->get();
        return view('changeCompany', compact('hotels'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'hotelId' => 'required|integer|exists:trn_hotels,hotelId',
        ]);

        $hotel = Hotel::where('hotelId', $request->hotelId)
            ->where('isVisible', 1)
            ->first();

        if ($hotel) {
            session([
                'hotelId' => $hotel->hotelId,
                'hotelName' => $hotel->hotelName,
                'licenceNo' => $hotel->licenceNo,
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Company changed successfully!');
    }

}
