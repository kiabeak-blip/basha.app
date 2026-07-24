<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_id', 'product_id', 'quality_grade_id',
    'target_qty', 'actual_qty', 'unit_type',
    'prep_style', 'notes',
    'unit_price', 'estimated_line_total', 'final_line_total',
    'station', 'item_status',
])]
class OrderItem extends Model
{
    protected function casts(): array
    {
        return [
            'target_qty' => 'decimal:2',
            'actual_qty' => 'decimal:2',
            'unit_price' => 'decimal:2',
            'estimated_line_total' => 'decimal:2',
            'final_line_total' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function qualityGrade(): BelongsTo
    {
        return $this->belongsTo(QualityGrade::class);
    }

    public function weightConfirmations(): HasMany
    {
        return $this->hasMany(WeightConfirmation::class);
    }
}
