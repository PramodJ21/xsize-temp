<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Type;
use Illuminate\Http\Request;

class GlobalItemController extends Controller
{

    public function index()
    {
        return view('globalItem.index');
    }


    public function create()
    {
        return view('globalItem.create');
    }


    public function getdata(Request $request)
    {

        $fetchType = $request->fetchType;

        if ($fetchType == 'type') {
            $data = Type::orderBy('typeName', 'DESC')->get();
        } elseif ($fetchType == 'brand') {
            $typeId = $request->typeId;
            $data = Brand::where('typeId', $typeId)->orderBy('brandName', 'DESC')->get();
        } elseif ($fetchType == 'size') {
            $term = $request->term;
            // $data = Size::where('sizeName', 'LIKE', '%' . $term . '%')
            //     ->select('sizeId', 'sizeName')
            //     ->get();
            $sizes = ['30', '60', '90', '750', '1', '500'];
            $data = array_values(array_filter(array_map(function ($size) {
                return [
                    'sizeId' => $size,
                    'sizeName' => $size
                ];
            }, $sizes), function ($size) use ($term) {
                return stripos($size['sizeName'], $term) !== false;
            }));
        } else {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Invalid request'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Data fetched successfully!'
        ]);
    }



    public function store(Request $request)
    {
        dd($request->all());
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }
}
