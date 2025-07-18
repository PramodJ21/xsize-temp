<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
    protected $table = 'trn_cases';

    protected $primaryKey = 'caseId';
    protected $fillable = [
        'caseName',
        'isVisible'
    ];
}
