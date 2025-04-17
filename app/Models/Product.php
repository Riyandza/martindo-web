<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'stock',
        'image'
    ];

    public function detailSales(): HasMany
    {
        return $this->hasMany(DetailSale::class);
    }
}

