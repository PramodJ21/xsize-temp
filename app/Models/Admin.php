<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    // use HasFactory;
    use HasRoles;
    use Notifiable;
    protected $table = 'users';
    protected $primaryKey = 'id';

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];


    public function hotels()
    {
        return $this->hasMany(Hotel::class, 'hotelId');
    }

    public function parentAdmin()
    {
        return $this->belongsTo(Admin::class, 'parent_id');
    }

    public function guardName()
    {
        return 'admin';
    }
}


