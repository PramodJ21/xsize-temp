<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    protected $table = 'trn_types';
    protected $primaryKey = 'typeId';

    protected $fillable = [
        'typeName',
        'isVisible,'
    ];


    public function brands()
    {
        return $this->hasMany(Brand::class, 'typeId', 'typeId');
    }
}
