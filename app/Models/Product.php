<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public const LOW_STOCK_LIMIT = 5;

    protected $fillable = [
        'name',
        'sku',
        'quantity',
        'price',
    ];

    public function isLowStock(): bool
    {
        return $this->quantity < self::LOW_STOCK_LIMIT;
    }

    public function stockValue(): float
    {
        return (float) ($this->quantity * $this->price);
    }
}
