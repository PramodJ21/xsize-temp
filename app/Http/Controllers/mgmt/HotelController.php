<?php

namespace App\Http\Controllers\mgmt;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $adminId = $request->input('adminId');

        $hotels = Hotel::with('admin')
            ->forUser($user, $adminId)
            ->paginate(10);

        $admins = Admin::where('userType', 'admin')->get();
        foreach ($hotels as $hotel) {
            if (!empty($hotel->licenceNo)) {
                $parts = explode('-', $hotel->licenceNo);
                $hotel->licenceType = implode('-', array_slice($parts, 0, -1));
                $hotel->licenceNumberOnly = end($parts);
            } else {
                $hotel->licenceType = null;
                $hotel->licenceNumberOnly = null;
            }
        }

        // dd($hotels);
        return view('mgmt.hotels', compact('hotels', 'adminId', 'admins'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'adminId' => 'required|integer',
            'hotelName' => 'required|string|max:255',
            'licenceNo' => 'required|string|max:50',
            'licenceType' => 'required|string',
            'scmUsername' => 'nullable|string|max:100',
            'scmPassword' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'isVisible' => 'nullable|boolean',
            'isActive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ]);
        }
        if ($request->licenceType === 'FL-II') {
            $Type = 'Wine Shop';
        } elseif ($request->licenceType === 'FL-BR-II') {
            $Type = 'Beer Shop';
        } elseif ($request->licenceType === 'FL-III') {
            $Type = 'Bar & Restorant';
        } else {
            $Type = 'CLUB';
        }
        $fullLicence = $request->licenceType . '-' . $request->licenceNo;

        $hotel = Hotel::create([
            'adminId' => $request->adminId,
            'hotelName' => $request->hotelName,
            'licenceNo' => $fullLicence,
            'countryLicenceNo' => $request->countryLicenceNo ?? null,
            'scmUsername' => $request->scmUsername,
            'scmPassword' => $request->scmPassword,
            'address' => $request->address,
            'type' => $Type,
            'isVisible' => $request->isVisible ?? 1,
            'isActive' => $request->isActive ?? 1,
            'addedBy' => auth()->id(),
            'modifyBy' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Hotel created successfully',
            'data' => $hotel
        ]);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'adminId' => 'required|integer',
            'hotelName' => 'required|string|max:255',
            'licenceNo' => 'required|string|max:50',
            'licenceType' => 'required|string',
            'scmUsername' => 'nullable|string|max:100',
            'scmPassword' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'isVisible' => 'nullable|boolean',
            'isActive' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $hotel = Hotel::findOrFail($id);
        if ($request->licenceType === 'FL-II') {
            $Type = 'Wine Shop';
        } elseif ($request->licenceType === 'FL-BR-II') {
            $Type = 'Beer Shop';
        } elseif ($request->licenceType === 'FL-III') {
            $Type = 'Bar & Restorant';
        } else {
            $Type = 'CLUB';
        }
        $fullLicence = $request->licenceType . '-' . $request->licenceNo;
        $hotel->update([
            'adminId' => $request->adminId,
            'hotelName' => $request->hotelName,
            'licenceNo' => $fullLicence,
            'countryLicenceNo' => $request->countryLicenceNo ?? null,
            'scmUsername' => $request->scmUsername,
            'scmPassword' => $request->scmPassword,
            'address' => $request->address,
            'type' => $Type,
            'isVisible' => $request->isVisible ?? 1,
            'isActive' => $request->isActive ?? 1,
            'modifyBy' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Hotel updated successfully');
    }

    public function delete(Request $request)
    {
        $hotel = Hotel::where('hotelId', $request->id)->first();
        if (!$hotel) {
            return response()->json(['success' => false, 'errors' => 'Hotel not found']);
        }
        $hotel->isVisible = 0;
        $hotel->save();
        return response()->json(['success' => true, 'message' => 'Hotel deleted successfully']);
    }
}
