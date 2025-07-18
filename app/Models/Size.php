<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $table = 'trn_sizes';

    protected $primaryKey = 'sizeId';
    protected $fillable = [
        'sizeML',
        'isVisible'
    ];
}
