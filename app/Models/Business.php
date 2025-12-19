<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;

class Business extends Authenticatable
{
    use HasFactory;

    protected $table = 'business';
    protected $primaryKey = 'business_id';
    public $incrementing = true;

    protected $fillable = [
        'business_name',
        'owner_name',
        'email',
        'phone',
        'address',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'business_id');
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}


