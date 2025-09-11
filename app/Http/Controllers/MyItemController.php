<?php

namespace App\Http\Controllers;

use App\Models\GlobalItem;
use App\Models\GlobalItemDetail;
use App\Models\MyItem;
use Auth;
use Illuminate\Http\Request;

class MyItemController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::user();
        $adminId = $request->input('adminId');
        $query = MyItem::with('Type', 'Brand', 'Quality')
            ->where('isVisible', 1)
            ->where('adminId', $admin->id);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('gItemName', 'like', "%{$q}%")
                    ->orWhere('gItemId', $q);
            });
        }

        $myItem = $query->forUser($admin, $adminId)->paginate(20)->withQueryString();
        return view('myItem.index', compact('myItem'));

    }


    public function getItems(Request $request)
    {
        $query = GlobalItem::with(
            'Type',
            'Brand',
            'Quality',
        )->select(
                'gItemId as id',
                'gItemName as value',
                'typeId',
                'brandId',
                'qualityId',
            )
            ->where('isVisible', 1)
            ->limit($request->limit)->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'value' => $item->value,
                    'typeName' => $item->Type->typeName ?? null,
                    'brandName' => $item->Brand->brandName ?? null,
                    'qualityName' => $item->Quality->qualityName ?? null,
                ];
            });

        if ($request->filled('q')) {
            $term = $request->term;
            $query->where(function ($qBuilder) use ($term) {
                $qBuilder->where('gItemName', 'like', "%{$term}%")
                    ->orWhere('gItemId', $term);
            });
        }
        return response()->json([
            'success' => true,
            'data' => $query,
            'message' => 'Data fetched successfully!'
        ]);
    }

    public function getItemDetail(Request $request)
    {
        $gItemId = $request->gItemId;
        $gItemDetails = GlobalItemDetail::with([
            'Size:sizeId,sizeML as sizeName',
            'Case:caseId,caseName',
            'PUnit:unitId,unitName',
            'SUnit:unitId,unitName'
        ])
            ->select(
                'giDetailId',
                'gItemId',
                'scmCode',
                'sizeId',
                'caseId',
                'pUnitId',
                'sUnitId',
                'relation'
            )
            ->where('gItemId', $gItemId)
            ->where('isVisible', 1)
            ->get()
            ->map(function ($item) {
                if ($item->caseId == 0) {
                    $item->case = null;
                }
                return $item;
            });
        if (!$gItemId) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Item not found'
            ]);
        }
        return response()->json([
            'success' => true,
            'data' => $gItemDetails,
            'message' => 'Data fetched successfully!'
        ]);
    }



    public function create()
    {
        return view('myItem.create');

    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        return view('myItem.edit');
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
