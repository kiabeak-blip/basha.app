<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderStatusChanged implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Order $order) {}

    // Notifies the server who placed the order, plus the cashier
    // (so "ready" / final pricing shows up on the cashier screen too).
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("server.{$this->order->server_id}"),
            new PrivateChannel("cashier.{$this->order->branch_id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'order.status_changed';
    }

    public function broadcastWith(): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'status' => $this->order->status,
            'final_total' => $this->order->final_total,
        ];
    }
}
