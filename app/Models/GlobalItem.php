<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalItem extends Model
{
    use HasFactory;

    // Specify the table name (since it doesn't follow Laravel's naming convention)
    protected $table = 'trn_global_item';

    // Set the primary key (since it's 'gitemId' not 'id')
    protected $primaryKey = 'gitemId';

    // Disable auto-incrementing if your ID isn't auto-incrementing
    public $incrementing = true; // Default is true, set to false if needed

    // Set the key type (usually 'int' for integers)
    protected $keyType = 'int';

    // Define which fields can be mass assigned
    protected $fillable = [
        'gitemName',
        'typeId', 
        'qualityId',
        'brandId',
        'modifyBy',
        'isVisible'
    ];

    // Define data type casting
    protected $casts = [
        'isVisible' => 'boolean',
        'typeId' => 'integer',
        'qualityId' => 'integer',
        'brandId' => 'integer',
        'modifyBy' => 'integer'
    ];

    // Disable timestamps if your table doesn't have them
    public $timestamps = true; // Set to false if no created_at/updated_at columns
}