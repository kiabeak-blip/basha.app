<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id', 'name', 'type', 'unit_type',
    'min_order_qty', 'qty_increment', 'prep_styles', 'service_fee', 'is_active',
])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'prep_styles' => 'array',
            'is_active' => 'boolean',
            'min_order_qty' => 'decimal:2',
            'qty_increment' => 'decimal:2',
            'service_fee' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function prices(): HasMany
    {
        return $this->hasMany(ProductPrice::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
