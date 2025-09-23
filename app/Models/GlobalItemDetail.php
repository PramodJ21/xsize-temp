<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalItemDetail extends Model
{
    use HasFactory;
    protected $table = 'trn_global_item_detail';
    protected $primaryKey = 'giDetailId';

    protected $fillable = [
        'gItemId',
        'scmCode',
        'sizeId',
        'caseId',
        'pUnitId',
        'sUnitId',
        'relation',
        'modifyBy',
        'isVisible',
    ];

    public function GlobalItem()
    {
        return $this->belongsTo(GlobalItem::class, 'gItemId', 'gItemId');
    }

    public function MyItems()
    {
        return $this->hasMany(MyItem::class, 'giDetailId', 'giDetailId');
    }

    public function Size()
    {
        return $this->belongsTo(Size::class, 'sizeId', 'sizeId');
    }
    public function Case()
    {
        return $this->belongsTo(Cases::class, 'caseId', 'caseId');
    }
    public function PUnit()
    {
        return $this->belongsTo(Unit::class, 'pUnitId', 'unitId');
    }
    public function SUnit()
    {
        return $this->belongsTo(Unit::class, 'sUnitId', 'unitId');
    }

    public function PurchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class, 'giDetailId', 'giDetailId');
    }
    
    public function SaleDetails()
    {
        return $this->hasMany(SaleDetail::class, 'giDetailId', 'giDetailId');
    }


    public function ModifyBy()
    {
        return $this->belongsTo(User::class, 'modifyBy', 'id')->select('id', 'name');
    }
}
