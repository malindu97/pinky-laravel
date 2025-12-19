<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $primaryKey = 'category_id';
    public $incrementing = true;

    protected $fillable = [
        'category_title',
        'category_description',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}


