<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $fillable = [
        'sale_date',
        'total_price',
        'total_pay',
        'total_return',
        'customer_id',
        'staff_id',
        'poin',
        // 'point_used'
    ];

    protected $dates = ['sale_date'];

    protected $casts = [
        'sale_date' => 'datetime',
        'total_price' => 'float',
        'total_pay' => 'float',
        'total_return' => 'float',
        // 'point_used' => 'integer'
    ];

    public function details(): HasMany
    {
        return $this->hasMany(DetailSale::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
