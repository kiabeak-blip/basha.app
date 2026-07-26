<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\WeightConfirmation;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $orders = Order::with('server')->latest('placed_at')->limit(50)->get();
        $payments = Payment::with(['order', 'cashier'])->latest()->limit(20)->get();
        $weightConfirmations = WeightConfirmation::with(['orderItem.product', 'orderItem.order', 'confirmedBy'])
            ->latest()
            ->limit(20)
            ->get();

        $stats = [
            'orders_today' => Order::whereDate('placed_at', $today)->count(),
            'revenue_today' => Payment::whereDate('created_at', $today)->sum('amount'),
            'pending_payment' => Order::where('payment_status', 'pending')->whereNotIn('status', ['cancelled'])->count(),
            'out_of_tolerance' => WeightConfirmation::where('within_tolerance', false)->count(),
        ];

        return view('admin.dashboard', [
            'orders' => $orders,
            'payments' => $payments,
            'weightConfirmations' => $weightConfirmations,
            'stats' => $stats,
        ]);
    }
}
