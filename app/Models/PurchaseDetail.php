<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $table = 'trn_purchase_details';
    protected $primaryKey = 'pdId';
    protected $fillable = [
        'pdId',
        'pId',
        'hotelId',
        // 'gItemId',
        'giDetailId',
        'batch',
        'mfg',
        'rate',
        'qty',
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

    public function Purchase()
    {
        return $this->belongsTo(Purchase::class, 'pId', 'pId');
    }

    public function GItem()
    {
        return $this->belongsTo(GlobalItem::class, 'gItemId', 'gItemId');
    }

    public function GIDetails()
    {
        return $this->belongsTo(GlobalItemDetail::class, 'giDetailId', 'giDetailId');
    }

    public function MyItem()
    {
        return $this->hasMany(MyItem::class, 'giDetailId', 'giDetailId');
    }

    public function ModifyBy()
    {
        return $this->belongsTo(User::class, 'modifyBy', 'id')->select('id', 'name');
    }
}
