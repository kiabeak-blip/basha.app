<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['order_item_id', 'confirmed_by', 'target_qty', 'actual_qty', 'variance_percent', 'within_tolerance'])]
class WeightConfirmation extends Model
{
    protected function casts(): array
    {
        return [
            'target_qty' => 'decimal:2',
            'actual_qty' => 'decimal:2',
            'variance_percent' => 'decimal:2',
            'within_tolerance' => 'boolean',
        ];
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
