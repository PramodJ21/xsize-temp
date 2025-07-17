<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quality extends Model
{

    protected $table = 'trn_qualities';

    protected $primaryKey = 'qualityId';
    protected $fillable = [
        'qualityName',
        'isVisible'
    ];

}
