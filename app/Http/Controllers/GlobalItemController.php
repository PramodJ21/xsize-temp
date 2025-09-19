<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Cases;
use App\Models\GlobalItem;
use App\Models\GlobalItemDetail;
use App\Models\Quality;
use App\Models\Size;
use App\Models\Type;
use Illuminate\Http\Request;

class GlobalItemController extends Controller
{

    public function __construct()
    {
        // $this->middleware('permission:page.Global Item List')->only('index');
        // $this->middleware('permission:manage users|create users')->only('store');
        // $this->middleware('permission:manage users|edit users')->only('update');
        // $this->middleware('permission:manage users|delete users')->only('delete');
    }
    // public function __construct()
    // {
    //     $this->middleware(function ($request, $next) {
    //         $user = auth()->user();
    //         if ($user->userType === 'user') {
    //             if (!$user->can('page.Global Item List')) {
    //                 abort(403, 'You do not have permission to access this page.');
    //             }
    //         }
    //         return $next($request);
    //     })->only(['index', 'create', 'show', 'edit', 'delete']);
    // }
    public function index(Request $request)
    {
        $query = GlobalItem::with('Type', 'Brand', 'Quality')
            ->where('isVisible', 1);
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('gItemName', 'like', "%{$q}%")
                    ->orWhere('gItemId', $q);
            });
        }

        $gitem = $query->paginate(20)->withQueryString();
        return view('globalItem.index', compact('gitem'));
    }



    public function create()
    {
        return view('globalItem.create');
    }

    public function checkName(Request $request)
    {
        $request->validate([
            'Name' => 'required|string'
        ]);
        $name = $request->input('Name');
        $exists = GlobalItem::
            where('isVisible', 1)->where('gItemName', 'LIKE', $name)
            ->exists();
        return response()->json($exists ? 1 : 0);
    }


    public function checkSCMcode(Request $request)
    {
        $request->validate([
            'SCM_Code' => 'required|string'
        ]);

        $scmCode = $request->input('SCM_Code');
        $existingRecord = GlobalItemDetail::with('GlobalItem')
            ->where('scmCode', $scmCode)
            ->whereHas('GlobalItem', function ($q) {
                $q->where('isVisible', 1);
            })
            ->first();

        if ($existingRecord) {
            return response()->json([
                'success' => 1,
                'SCM_Code' => $scmCode,
                'GItem_Name' => $existingRecord->GlobalItem->gItemName ?? 'Unknown Item'
            ]);
        }

        return response()->json([
            'success' => 0,
            'message' => 'SCM Code is available'
        ]);
    }


    public function getdata(Request $request)
    {
        $fetchType = $request->fetchType;
        if ($fetchType == 'type') {
            $data = Type::orderBy('typeName', 'DESC')->get();
        } elseif ($fetchType == 'brand') {
            $typeId = $request->typeId;
            $data = Brand::where('typeId', $typeId)
                ->orderBy('brandName', 'DESC')
                ->get();
        } elseif ($fetchType == 'size') {
            $term = $request->term;
            $sizes = Size::where('sizeML', 'LIKE', '%' . $term . '%')
                ->select('sizeId', 'sizeML as sizeName')
                ->limit(10)
                ->orderBy('sizeML', 'DESC')
                ->get();

            $data = $sizes->map(function ($size) {
                return [
                    'sizeId' => $size->sizeId,
                    'sizeName' => $size->sizeName,
                ];
            })->values()->toArray();
        } elseif ($fetchType == 'case') {
            $term = $request->term;
            $cases = Cases::where('caseName', 'LIKE', '%' . $term . '%')
                ->select('caseId', 'caseName')
                ->limit(10)
                ->orderBy('caseId', 'asc')
                ->get();

            $data = $cases->map(function ($case) {
                return [
                    'caseId' => $case->caseId,
                    'caseName' => $case->caseName,
                ];
            })->values()->toArray();
        } elseif ($fetchType == 'gitem') {
            $gItemId = $request->gItemId;
            $data = GlobalItem::with([
                'Type:typeId,typeName',
                'Brand:brandId,brandName',
                'Quality:qualityId,qualityName'
            ])
                ->select('gItemId', 'gItemName', 'typeId', 'brandId', 'qualityId')
                ->where('gItemId', $gItemId)
                ->where('isVisible', 1)
                ->first();
        } elseif ($fetchType == 'gitemEdit') {
            $gItemId = $request->gItemId;

            $gItem = GlobalItem::select('gItemId', 'gItemName', 'typeId', 'brandId', 'qualityId')
                ->where('gItemId', $gItemId)
                ->where('isVisible', 1)
                ->first();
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



            if (!$gItem) {
                return response()->json([
                    'success' => false,
                    'data' => [],
                    'message' => 'Item not found'
                ]);
            }
            $types = Type::where('isVisible', 1)
                ->orderBy('typeName', 'DESC')
                ->get(['typeId', 'typeName']);

            $brands = Brand::where('typeId', $gItem->typeId)
                ->where('isVisible', 1)
                ->orderBy('brandName', 'DESC')
                ->get(['brandId', 'brandName']);

            $qualities = Quality::where('isVisible', 1)
                ->orderBy('qualityName', 'DESC')
                ->get(['qualityId', 'qualityName']);
            $data = [
                'gItem' => $gItem,
                'types' => $types,
                'brands' => $brands,
                'qualities' => $qualities,
                'gItemDetails' => $gItemDetails,
            ];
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
        // Validate basic inputs
        // dd($request->all());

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
        // dd($validated['rowData']);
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
        return redirect()->route('globalItem')
            ->with('success', 'Global Item created successfully!');
    }

    public function edit(string $id)
    {
        $gItemId = $id;
        // dd($gitem);
        return view('globalItem.edit', compact(var_name: 'gItemId'));
    }


    public function update(Request $request, string $id)
    {
        // dd($request->all());

        // Validate basic inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|integer',
            'brand' => 'required|integer',
            'quality' => 'required|integer',
            'rowData' => 'required|array',
            'giDetailId' => 'nullable|array',
        ]);

        $globalItem = GlobalItem::findOrFail($id);
        $globalItem->update([
            'gItemName' => $validated['name'],
            'typeId' => $validated['type'],
            'brandId' => $validated['brand'],
            'qualityId' => $validated['quality'],
            'modifyBy' => auth()->id(),
        ]);

        foreach ($validated['rowData'] as $index => $row) {
            $parts = explode(':', $row);
            [$code, $sizeId, $caseId, $pUnitId, $sUnitId, $relation] = $parts;

            $giDetailId = $validated['giDetailId'][$index] ?? null;

            if ($giDetailId) {
                $detail = GlobalItemDetail::find($giDetailId);
                if ($detail) {
                    $detail->update([
                        'scmCode' => $code,
                        'sizeId' => $sizeId,
                        'caseId' => $caseId,
                        'pUnitId' => $pUnitId,
                        'sUnitId' => $sUnitId,
                        'relation' => $relation,
                        'modifyBy' => auth()->id(),
                    ]);
                }
            } else {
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
        }

        return redirect()->route('globalItem')
            ->with('success', 'Global Item updated successfully!');
    }


    public function delete(Request $request)
    {
        $gItemId = GlobalItem::where('gItemId', $request->id)->first();

        if (!$gItemId) {
            return response()->json(['success' => false, 'errors' => 'Item not found']);
        }

        // Soft delete the GlobalItem
        $gItemId->isVisible = 0;
        $gItemId->save();

        // Soft delete all related GlobalItemDetail records
        GlobalItemDetail::where('gItemId', $request->id)
            ->update(['isVisible' => 0]);

        return response()->json(['success' => true, 'message' => 'Item deleted successfully']);
    }
}
