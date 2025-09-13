<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;
    protected $table = 'trn_purchase';
    protected $primaryKey = 'pId';

    protected $fillable = [
        'hotelId',
        'tpDate',
        'tpNo',
        'supplierId',
        'amount',
        'modifyBy',
        'isVisible',
        'isActive',
    ];

    public function scopeForHotel($query)
    {
        $hotelId = session('hotelId');
        $query->where('isVisible', 1);
        $query->where('hotelId', $hotelId);
        return $query;
    }


    public function Hotel()
    {
        return $this->belongsTo(Hotel::class, 'hotelId', 'hotelId');
    }

    public function PDetails()
    {
        return $this->belongsTo(PurchaseDetail::class, 'pId', 'pId');
    }

    public function GItem()
    {
        return $this->belongsTo(GlobalItem::class, 'gItemId', 'gItemId');
    }

    public function GIDetails()
    {
        return $this->belongsTo(GlobalItemDetail::class, 'giDetailId', 'giDetailId');
    }

    public function Supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplierId', 'id');
    }


    public function ModifyBy()
    {
        return $this->belongsTo(User::class, 'modifyBy', 'id')->select('id', 'name');
    }
}
