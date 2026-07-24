<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'order_number', 'branch_id', 'server_id', 'table_or_customer',
    'status', 'payment_status', 'payment_method',
    'estimated_total', 'final_total', 'placed_at', 'ready_at', 'paid_at',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'estimated_total' => 'decimal:2',
            'final_total' => 'decimal:2',
            'placed_at' => 'datetime',
            'ready_at' => 'datetime',
            'paid_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(User::class, 'server_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
