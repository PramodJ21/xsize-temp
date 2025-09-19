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
        $hotelId = session('hotelId');
        $adminId = $request->input('adminId');

        $query = GlobalItem::query()
            ->where('trn_global_item.isVisible', 1)
            ->whereHas('MyItems', function ($q) use ($hotelId, $admin, $adminId) {
                $q->where('hotelId', $hotelId)
                    ->where('isVisible', 1)
                    ->forUser($admin, $adminId);
            })
            ->with([
                'Type',
                'Brand',
                'Quality',
                // 'MyItems' => function ($q) use ($hotelId, $admin, $adminId) {
                //     $q->where('hotelId', $hotelId)
                //         ->forUser($admin, $adminId)
                //         ->select([
                //             'myItemId',
                //             'gItemId',
                //             'giDetailId',
                //             'purchaseRate',
                //             'saleRate',
                //             'initialStock',
                //             'hotelId',
                //             'adminId',
                //         ]);
                // }
            ]);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('gItemName', 'like', "%{$q}%")
                    ->orWhere('gItemId', $q);
            });
        }

        $myItem = $query->paginate(20)->withQueryString();
        // dd($myItem);

        return view('myItem.index', compact('myItem'));


    }


    public function getItems(Request $request)
    {
        $hotelId = session('hotelId');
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
            ->whereDoesntHave('MyItems', function ($q) use ($hotelId) {
                $q->where('hotelId', $hotelId)
                    ->where('isVisible', 1);
            });


        if ($request->filled('term')) {
            $term = $request->term;
            $query->where(function ($qBuilder) use ($term) {
                $qBuilder->where('gItemName', 'like', "%{$term}%")
                    ->orWhere('gItemId', $term);
            });
        }
        $items = $query->limit($request->limit)->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'value' => $item->value,
                'typeName' => $item->Type->typeName ?? null,
                'brandName' => $item->Brand->brandName ?? null,
                'qualityName' => $item->Quality->qualityName ?? null,
            ];
        });


        return response()->json([
            'success' => true,
            'data' => $items,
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
    public function getMyItems(Request $request)
    {
        $gItemId = $request->input('gItemId'); // dynamic from request
        $admin = Auth::user();
        $hotelId = session('hotelId');
        $adminId = $request->input('adminId');

        $myItem = GlobalItem::query()
            ->where('trn_global_item.isVisible', 1)
            ->where('gItemId', $gItemId)
            ->whereHas('MyItems', function ($q) use ($hotelId, $admin, $adminId) {
                $q->where('hotelId', $hotelId)
                    ->where('isVisible', 1)
                    ->forUser($admin, $adminId);
            })
            ->with([
                'Type',
                'Brand',
                'Quality',
                'MyItems' => function ($q) use ($hotelId, $admin, $adminId) {
                    $q->where('hotelId', $hotelId)
                        ->forUser($admin, $adminId)
                        ->select([
                            'myItemId',
                            'gItemId',
                            'giDetailId',
                            'purchaseRate',
                            'saleRate',
                            'initialStock',
                            'hotelId',
                            'adminId',
                        ])
                        ->with([
                            'GIDetails' => function ($q) {
                                $q->select([
                                    'giDetailId',
                                    'gItemId',
                                    'scmCode',
                                    'sizeId',
                                    'pUnitId',
                                    'sUnitId',
                                    'relation'
                                ])->with([
                                            'Size:sizeId,sizeML as sizeName',
                                            'PUnit:unitId,unitName',
                                            'SUnit:unitId,unitName',
                                        ]);
                            }
                        ]);
                }
            ])
            ->first();

        if (!$myItem) {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'Item not found'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $myItem,
            'message' => 'Data fetched successfully!'
        ]);
    }
    public function create()
    {
        return view('myItem.create');

    }

    public function store(Request $request)
    {
        // dd(session('hotelId'));
        $validated = $request->validate([
            "Id" => "required|exists:trn_global_item,gItemId",
            "purchaseRate" => "required|array",
            "saleRate" => "required|array",
            "initialStock" => "required|array",
            "giDetailId" => "required|array",
        ]);

        foreach ($validated['giDetailId'] as $index => $giDetailId) {
            MyItem::create([
                'adminId' => auth()->id(),
                'hotelId' => session('hotelId'),
                'gItemId' => $validated['Id'],
                'giDetailId' => $giDetailId,
                'purchaseRate' => $validated['purchaseRate'][$index] ?? 0,
                'saleRate' => $validated['saleRate'][$index] ?? 0,
                'initialStock' => $validated['initialStock'][$index] ?? 0,
                'modifyBy' => auth()->id(),
                'isVisible' => 1,
            ]);
        }

        return redirect()->route('myItem')
            ->with("success", "Item(s) stored successfully!");
    }

    public function show(string $id)
    {

    }

    public function edit(string $id)
    {
        $gItemId = $id;
        return view('myItem.edit', compact(var_name: 'gItemId'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            "Id" => "required|exists:trn_global_item,gItemId",
            "purchaseRate" => "required|array",
            "saleRate" => "required|array",
            "initialStock" => "required|array",
            "giDetailId" => "required|array",
            "myItemId" => "required|array",
        ]);

        foreach ($validated['giDetailId'] as $index => $giDetailId) {
            $myItemId = $validated['myItemId'][$index] ?? null;

            if ($myItemId) {
                MyItem::where('myItemId', $myItemId)
                    ->update([
                        'purchaseRate' => $validated['purchaseRate'][$index] ?? 0,
                        'saleRate' => $validated['saleRate'][$index] ?? 0,
                        'initialStock' => $validated['initialStock'][$index] ?? 0,
                        'modifyBy' => auth()->id(),
                    ]);
            }
            // else {
            //     MyItem::create([
            //         'adminId'      => auth()->id(),
            //         'hotelId'      => session('hotelId'),
            //         'gItemId'      => $validated['Id'],
            //         'giDetailId'   => $giDetailId,
            //         'purchaseRate' => $validated['purchaseRate'][$index] ?? 0,
            //         'saleRate'     => $validated['saleRate'][$index] ?? 0,
            //         'initialStock' => $validated['initialStock'][$index] ?? 0,
            //         'modifyBy'     => auth()->id(),
            //         'isVisible'    => 1,
            //     ]);
            // }
        }
        return redirect()->route('myItem')
            ->with("success", "Item(s) updated successfully!");

    }

    public function delete(Request $request)
    {
        $updated = MyItem::where('gItemId', $request->id)
            ->update(['isVisible' => 0]);
        if ($updated === 0) {
            return response()->json(['success' => false, 'errors' => 'Item not found.']);
        }
        return response()->json(['success' => true, 'message' => 'Item(s) deleted successfully!']);
    }

}
