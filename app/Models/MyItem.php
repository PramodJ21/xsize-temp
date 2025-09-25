<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MyItem extends Model
{
    use HasFactory;

    protected $table = 'trn_my_item';
    protected $primaryKey = 'myItemId';

    protected $fillable = [
        'adminId',
        'hotelId',
        'gItemId',
        'giDetailId',
        'purchaseRate',
        'saleRate',
        'initialStock',
        'modifyBy',
        'isVisible',
        'isActive'
    ];

    public function scopeForUser($query, $user, $adminId = null)
    {
        $query->where('isVisible', 1);
        if ($user->userType === 'admin') {
            $query->where('adminId', $user->id);
        } elseif ($user->userType === 'superAdmin') {
            if (!empty($adminId)) {
                $query->where('adminId', $adminId);
            }
        }

        return $query;
    }


    public function GItem()
    {
        return $this->belongsTo(GlobalItem::class, 'gItemId', 'gItemId');
    }

    public function GIDetails()
    {
        return $this->belongsTo(GlobalItemDetail::class, 'giDetailId', 'giDetailId');
    }

    public function ModifyBy()
    {
        return $this->belongsTo(User::class, 'modifyBy', 'id');
    }
}
