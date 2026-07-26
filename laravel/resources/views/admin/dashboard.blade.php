@extends('admin.layout')

@section('title', 'Dashboard')
@section('head')
    <meta http-equiv="refresh" content="30">
@endsection

@section('content')
    <div class="stats">
        <div class="stat-card">
            <div class="value">{{ $stats['orders_today'] }}</div>
            <div class="label">Orders today</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ number_format($stats['revenue_today'], 0) }} birr</div>
            <div class="label">Revenue today</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['pending_payment'] }}</div>
            <div class="label">Awaiting payment</div>
        </div>
        <div class="stat-card">
            <div class="value">{{ $stats['out_of_tolerance'] }}</div>
            <div class="label">Weight variance flags</div>
        </div>
    </div>

    <section>
        <h2>Recent orders</h2>
        @if ($orders->isEmpty())
            <div class="empty">No orders yet.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Server</th>
                        <th>Table / customer</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Total</th>
                        <th>Placed</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->server->name }}</td>
                            <td>{{ $order->table_or_customer ?? '—' }}</td>
                            <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                            <td><span class="badge badge-{{ $order->payment_status }}">{{ $order->payment_status }}</span></td>
                            <td>{{ number_format($order->final_total ?? $order->estimated_total, 0) }} birr</td>
                            <td>{{ $order->placed_at?->format('M j, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section>
        <h2>Recent payments</h2>
        @if ($payments->isEmpty())
            <div class="empty">No payments yet.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Cashier</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Reference</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $payment->order->order_number }}</td>
                            <td>{{ $payment->cashier->name }}</td>
                            <td>{{ $payment->method }}</td>
                            <td>{{ number_format($payment->amount, 0) }} birr</td>
                            <td>{{ $payment->reference ?? '—' }}</td>
                            <td>{{ $payment->created_at->format('M j, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    <section>
        <h2>Recent weight confirmations</h2>
        @if ($weightConfirmations->isEmpty())
            <div class="empty">No weight confirmations yet.</div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Product</th>
                        <th>Target</th>
                        <th>Actual</th>
                        <th>Variance</th>
                        <th>Confirmed by</th>
                        <th>When</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($weightConfirmations as $wc)
                        <tr>
                            <td>{{ $wc->orderItem->order->order_number }}</td>
                            <td>{{ $wc->orderItem->product->name }}</td>
                            <td>{{ $wc->target_qty }}</td>
                            <td>{{ $wc->actual_qty }}</td>
                            <td class="{{ $wc->within_tolerance ? '' : 'out-of-tolerance' }}">
                                {{ $wc->variance_percent }}%
                            </td>
                            <td>{{ $wc->confirmedBy->name }}</td>
                            <td>{{ $wc->created_at->format('M j, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection
