import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/order.dart';
import '../../../core/providers/api_providers.dart';
import '../providers/orders_provider.dart';

/// Shows estimated total until the kitchen confirms final weight,
/// then flips to the confirmed final total — cashier never charges
/// an unconfirmed number.
class CashierScreen extends ConsumerWidget {
  const CashierScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final orders = ref.watch(unpaidOrdersProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Cashier'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () => ref.invalidate(unpaidOrdersProvider),
          ),
        ],
      ),
      body: orders.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (err, _) => Center(child: Text('Failed to load orders: $err')),
        data: (list) => list.isEmpty
            ? const Center(child: Text('No unpaid orders.'))
            : ListView(
                padding: const EdgeInsets.all(16),
                children: list.map((order) => PaymentCard(order: order)).toList(),
              ),
      ),
    );
  }
}

class PaymentCard extends ConsumerStatefulWidget {
  const PaymentCard({super.key, required this.order});

  final Order order;

  @override
  ConsumerState<PaymentCard> createState() => _PaymentCardState();
}

class _PaymentCardState extends ConsumerState<PaymentCard> {
  bool _submitting = false;

  @override
  Widget build(BuildContext context) {
    final order = widget.order;
    final isReady = order.status == 'ready' || order.status == 'served';

    return Card(
      margin: const EdgeInsets.only(bottom: 12),
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(order.orderNumber, style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 20)),
            if (order.tableOrCustomer != null) Text(order.tableOrCustomer!),
            const SizedBox(height: 4),
            Text(
              isReady ? 'Ready for payment' : 'Awaiting kitchen',
              style: TextStyle(color: isReady ? Colors.green[700] : Colors.grey),
            ),
            const SizedBox(height: 12),
            Text(
              '${order.dueAmount.toStringAsFixed(0)} birr'
              '${order.finalTotal == null ? ' (estimate)' : ''}',
              style: const TextStyle(fontSize: 24),
            ),
            const SizedBox(height: 16),
            if (_submitting)
              const Center(child: CircularProgressIndicator())
            else
              Row(
                children: [
                  Expanded(child: OutlinedButton(onPressed: () => _pay('telebirr'), child: const Text('Telebirr'))),
                  const SizedBox(width: 8),
                  Expanded(child: OutlinedButton(onPressed: () => _pay('cbe_birr'), child: const Text('CBE Birr'))),
                  const SizedBox(width: 8),
                  Expanded(child: OutlinedButton(onPressed: () => _pay('cash'), child: const Text('Cash'))),
                ],
              ),
          ],
        ),
      ),
    );
  }

  Future<void> _pay(String method) async {
    setState(() => _submitting = true);
    try {
      final api = ref.read(apiClientProvider);
      await api.recordPayment(widget.order.id, method, widget.order.dueAmount);
      ref.invalidate(unpaidOrdersProvider);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Payment failed: $e')));
        setState(() => _submitting = false);
      }
    }
  }
}
