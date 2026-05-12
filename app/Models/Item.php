<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
    'name',
    'category_id',
    'stock',
    'price',
    'purchase_price',
    'unit',
    'size',
    'min_stock',
    'location',
    'description',
    'photo'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}