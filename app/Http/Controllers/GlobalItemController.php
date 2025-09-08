<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\GlobalItem;
use App\Models\GlobalItemDetail;
use App\Models\Size;
use App\Models\Type;
use Illuminate\Http\Request;

class GlobalItemController extends Controller
{

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = auth()->user();
            if ($user->userType === 'user') {
                if (!$user->can('page.Global Item List')) {
                    abort(403, 'You do not have permission to access this page.');
                }
            }
            return $next($request);
        })->only(['index', 'create', 'show', 'edit', 'delete']);
    }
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
            $sizes = Size::where('sizeML', 'LIKE', '%' . $term . '%')
                ->select('sizeId', 'sizeML as sizeName')
                ->get();
            $data = $sizes->map(function ($size) {
                return [
                    'sizeId' => $size->sizeName,
                    // 'sizeId' => $size->sizeId,
                    'sizeName' => $size->sizeName
                ];
            })->values()->toArray();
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
        // dd($request->all());
        // Validate basic inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|integer',
            'brand' => 'required|integer',
            'quality' => 'required|integer',
            'rowData' => 'required|array',
        ]);
        // Insert into GlobalItem
        $globalItem = GlobalItem::create([
            'gItemName' => $validated['name'],
            'typeId' => $validated['type'],
            'brandId' => $validated['brand'],
            'qualityId' => $validated['quality'],
            'modifyBy' => auth()->id(),
            'isVisible' => 1,
        ]);

        foreach ($validated['rowData'] as $row) {
            $parts = explode(':', $row);
            [$code, $sizeId, $caseId, $pUnitId, $sUnitId, $relation] = $parts;

            GlobalItemDetail::create([
                'gItemId' => $globalItem->gItemId,
                'scmCode' => $code,
                'sizeId' => $sizeId,
                'caseId' => $caseId,
                'pUnitId' => $pUnitId,
                'sUnitId' => $sUnitId,
                'relation' => $relation,
                'modifyBy' => auth()->id(),
            ]);
        }
        return redirect()->route('globalItem.index')
            ->with('success', 'Global Item created successfully!');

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
