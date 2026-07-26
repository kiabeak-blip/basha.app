<?php

namespace App\Http\Controllers\Api;

use App\Events\OrderPlaced;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        return Order::where('branch_id', $data['branch_id'])
            ->where('payment_status', 'pending')
            ->whereNotIn('status', ['cancelled'])
            ->with('items.product')
            ->oldest('placed_at')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'table_or_customer' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quality_grade_id' => ['nullable', 'exists:quality_grades,id'],
            'items.*.target_qty' => ['required', 'numeric', 'min:0.01'],
            'items.*.prep_style' => ['nullable', 'string', 'max:255'],
            'items.*.notes' => ['nullable', 'string'],
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'branch_id' => $data['branch_id'],
                'server_id' => $request->user()->id,
                'table_or_customer' => $data['table_or_customer'] ?? null,
                'status' => 'placed',
                'payment_status' => 'pending',
                'estimated_total' => 0,
                'placed_at' => now(),
            ]);

            $total = 0;

            foreach ($data['items'] as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);

                $priceQuery = ProductPrice::where('product_id', $product->id);
                $itemData['quality_grade_id'] ?? null
                    ? $priceQuery->where('quality_grade_id', $itemData['quality_grade_id'])
                    : $priceQuery->whereNull('quality_grade_id');
                $price = $priceQuery->firstOrFail();

                $lineTotal = round(
                    $price->price * $itemData['target_qty'] + (float) ($product->service_fee ?? 0),
                    2
                );

                $order->items()->create([
                    'product_id' => $product->id,
                    'quality_grade_id' => $itemData['quality_grade_id'] ?? null,
                    'target_qty' => $itemData['target_qty'],
                    'unit_type' => $product->unit_type,
                    'prep_style' => $itemData['prep_style'] ?? null,
                    'notes' => $itemData['notes'] ?? null,
                    'unit_price' => $price->price,
                    'estimated_line_total' => $lineTotal,
                    'station' => $product->type === 'raw' ? 'butcher' : 'kitchen',
                    'item_status' => 'queued',
                ]);

                $total += $lineTotal;
            }

            $order->update(['estimated_total' => $total]);

            return $order;
        });

        $order->load('items.product');

        event(new OrderPlaced($order));

        return response()->json($order, 201);
    }

    private function nextOrderNumber(): string
    {
        $today = now()->format('Ymd');
        $countToday = Order::whereDate('created_at', now()->toDateString())->count();

        return sprintf('BSH-%s-%03d', $today, $countToday + 1);
    }
}
