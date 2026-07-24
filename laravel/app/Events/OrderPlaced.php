<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderPlaced implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Order $order) {}

    // Fans out to both stations that need to know about a new order.
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("kitchen.{$this->order->branch_id}"),
            new PrivateChannel("cashier.{$this->order->branch_id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'order.placed';
    }

    public function broadcastWith(): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'estimated_total' => $this->order->estimated_total,
            'items' => $this->order->items()->with('product')->get(),
        ];
    }
}
