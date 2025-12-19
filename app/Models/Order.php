<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $primaryKey = 'order_id';
    public $incrementing = true;

    protected $fillable = [
        'username',
        'address',
        'contact',
        'payment_method',
        'payment_status',
        'total',
        'status',
        'order_date',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'order_date' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity');
    }
}


