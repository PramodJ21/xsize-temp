<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalItem extends Model
{
    use HasFactory;
    protected $table = 'trn_global_item';
    protected $primaryKey = 'gItemId';

    protected $fillable = [
        'gItemName',
        'typeId',
        'qualityId',
        'brandId',
        'modifyBy',
        'isVisible',
        'isActive'
    ];


    // public function scopeavailable($query, $user, $adminId = null)
    // {
    //     $query->where('isVisible', 1);
    //     if ($user->userType === 'admin') {
    //         $query->where('adminId', $user->id);
    //     } elseif ($user->userType === 'superAdmin') {
    //         if (!empty($adminId)) {
    //             $query->where('adminId', $adminId);
    //         }
    //     }

    //     return $query;
    // }



    public function GIDetails()
    {
        return $this->hasMany(GlobalItemDetail::class, 'gItemId', 'gItemId');
    }
    public function MyItems()
    {
        return $this->hasMany(MyItem::class, 'gItemId', 'gItemId');
    }
    public function Type()
    {
        return $this->belongsTo(Type::class, 'typeId', 'typeId');
    }
    public function Quality()
    {
        return $this->belongsTo(Quality::class, 'qualityId', 'qualityId');
    }
    public function Brand()
    {
        return $this->belongsTo(Brand::class, 'brandId', 'brandId');
    }

    public function ModifyBy()
    {
        return $this->belongsTo(User::class, 'id', 'modifyBy');
    }
}
