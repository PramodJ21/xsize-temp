<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;

    protected $table = 'trn_hotels';

    protected $primaryKey = 'hotelId';
    protected $fillable = [
        'adminId',
        'hotelName',
        'licenceNo',
        'countryLicenceNo',
        'scmUsername',
        'scmPassword',
        'address',
        'type',
        'isVisible',
        'isActive',
        'addedBy',
        'modifyBy',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'adminId');
    }
    public function scopeForUser($query, $user, $adminId = null)
    {
        $query->where('isVisible', 1);
        if ($user->userType === 'admin') {
            $query->where('adminId', $user->id);
        } elseif ($user->userType === 'superAdmin') {
            if (!empty($adminId)) {
                $query->where('adminId', $adminId);
            }
        }

        return $query;
    }

     public function Sale()
    {
        return $this->belongsTo(Sale::class, 'sId', 'sId');
    }
     public function Purchase()
    {
        return $this->belongsTo(Purchase::class, 'pId', 'pId');
    }


}
