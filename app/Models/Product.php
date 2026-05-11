<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'brand_id',
        'name',
        'price',
        'stock',
        'description'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}