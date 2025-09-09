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
        'typeId',
        'qualityId',
        'brandId',
        'modifyBy',
        'isVisible',
        'isActive'
    ];

    public function GIDetails()
    {
        return $this->hasMany(GlobalItemDetail::class, 'myItemId', 'gItemId');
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
