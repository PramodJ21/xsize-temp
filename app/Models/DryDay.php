<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DryDay extends Model
{
    use HasFactory;

    protected $table = 'dry_day';

    protected $primaryKey = 'dryDayId';
    protected $fillable = [
        'eventName',
        'eventDate',
        'modifyBy',
        'isVisible'
    ];
}
