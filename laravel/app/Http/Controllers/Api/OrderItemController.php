<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderStatusChanged;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        return OrderItem::whereHas('order', function ($query) use ($data) {
            $query->where('branch_id', $data['branch_id'])
                ->whereNotIn('status', ['cancelled']);
        })
            ->where('item_status', '!=', 'ready')
            ->with(['product', 'order'])
            ->oldest()
            ->get();
    }

    public function update(Request $request, OrderItem $orderItem)
    {
        $data = $request->validate([
            'item_status' => ['required', 'in:queued,preparing,ready'],
        ]);

        $orderItem->update($data);

        $order = $orderItem->order;
        if ($order->items()->where('item_status', '!=', 'ready')->doesntExist()) {
            $finalTotal = $order->items->sum(fn ($item) => $item->final_line_total ?? $item->estimated_line_total);
            $order->update(['status' => 'ready', 'ready_at' => now(), 'final_total' => $finalTotal]);
            event(new OrderStatusChanged($order));
        }

        return $orderItem->fresh('product');
    }

    public function confirmWeight(Request $request, OrderItem $orderItem)
    {
        $data = $request->validate([
            'actual_qty' => ['required', 'numeric', 'min:0.01'],
        ]);

        $variance = (($data['actual_qty'] - $orderItem->target_qty) / $orderItem->target_qty) * 100;

        $orderItem->weightConfirmations()->create([
            'confirmed_by' => $request->user()->id,
            'target_qty' => $orderItem->target_qty,
            'actual_qty' => $data['actual_qty'],
            'variance_percent' => round($variance, 2),
            'within_tolerance' => abs($variance) <= 10,
        ]);

        $finalLineTotal = round(
            $orderItem->unit_price * $data['actual_qty'] + ((float) ($orderItem->product->service_fee ?? 0)),
            2
        );

        $orderItem->update([
            'actual_qty' => $data['actual_qty'],
            'final_line_total' => $finalLineTotal,
        ]);

        return $orderItem->fresh('product');
    }
}
