<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'trn_units';

    protected $primaryKey = 'unitId';
    protected $fillable = [
        'unitName',
        'isVisible'
    ];
}
