<?php

namespace App\Models\mgmt;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    use HasFactory;

    protected $table = 'trn_type';
    protected $primaryKey = 'typeId';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'typeName',
        'modifyBy',
        'isVisible'
    ];

    protected $casts = [
        'isVisible' => 'boolean',
        'modifyBy' => 'integer'
    ];

    public $timestamps = true;
}