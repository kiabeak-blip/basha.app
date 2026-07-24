<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'method' => ['required', 'in:cash,telebirr,cbe_birr'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reference' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = $order->payments()->create([
            ...$data,
            'cashier_id' => $request->user()->id,
        ]);

        $totalPaid = $order->payments()->sum('amount');
        $due = $order->final_total ?? $order->estimated_total;

        if ($totalPaid >= $due) {
            $order->update([
                'payment_status' => 'paid',
                'payment_method' => $data['method'],
                'paid_at' => now(),
                'status' => 'paid',
            ]);
        }

        return response()->json($payment, 201);
    }
}
