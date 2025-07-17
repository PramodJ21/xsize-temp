<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'trn_brands';
    protected $primaryKey = 'brandId';

    protected $fillable = [
        'brandName',
        'typeId',
        'isVisible'
    ];

    public function type()
    {
        return $this->belongsTo(Type::class, 'typeId', 'typeId');
    }
}
