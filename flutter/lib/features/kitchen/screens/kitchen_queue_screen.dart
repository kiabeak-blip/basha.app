import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/order.dart';
import '../../../core/providers/api_providers.dart';
import '../providers/queue_provider.dart';

/// Landscape, card-based queue. Large touch targets since staff
/// often have wet or gloved hands mid-prep. Sorted oldest-first;
/// wire a color tier (green -> amber -> red) once you add wait-time.
class KitchenQueueScreen extends ConsumerWidget {
  const KitchenQueueScreen({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final queue = ref.watch(queueProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('Kitchen queue'),
        actions: [
          IconButton(
            icon: const Icon(Icons.refresh),
            onPressed: () => ref.invalidate(queueProvider),
          ),
        ],
      ),
      body: queue.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (err, _) => Center(child: Text('Failed to load queue: $err')),
        data: (items) => items.isEmpty
            ? const Center(child: Text('No open items — queue is clear.'))
            : GridView.builder(
                padding: const EdgeInsets.all(16),
                gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
                  crossAxisCount: 3,
                  mainAxisSpacing: 16,
                  crossAxisSpacing: 16,
                  childAspectRatio: 0.9,
                ),
                itemCount: items.length,
                itemBuilder: (context, index) => OrderCard(item: items[index]),
              ),
      ),
    );
  }
}

class OrderCard extends ConsumerStatefulWidget {
  const OrderCard({super.key, required this.item});

  final OrderItem item;

  @override
  ConsumerState<OrderCard> createState() => _OrderCardState();
}

class _OrderCardState extends ConsumerState<OrderCard> {
  final _weightController = TextEditingController();
  bool _submitting = false;

  @override
  void dispose() {
    _weightController.dispose();
    super.dispose();
  }

  // Raw items are weighed at the butcher station before they can be
  // marked ready; prepared/menu items just get marked ready directly.
  bool get _needsWeight => widget.item.station == 'butcher';

  @override
  Widget build(BuildContext context) {
    final item = widget.item;

    return Card(
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text(
              item.orderNumber ?? '#${item.orderId}',
              style: const TextStyle(fontWeight: FontWeight.w600, fontSize: 18),
            ),
            if (item.tableOrCustomer != null)
              Text(item.tableOrCustomer!, style: Theme.of(context).textTheme.bodySmall),
            const SizedBox(height: 8),
            Expanded(
              child: Text(
                '${item.productName} — target ${item.targetQty} ${item.unitType}'
                '${item.prepStyle != null ? '\n${item.prepStyle}' : ''}'
                '${item.notes != null && item.notes!.isNotEmpty ? '\n${item.notes}' : ''}',
              ),
            ),
            if (_needsWeight) ...[
              TextField(
                controller: _weightController,
                enabled: !_submitting,
                decoration: const InputDecoration(labelText: 'Actual weight (kg)', isDense: true),
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
              ),
              const SizedBox(height: 8),
            ],
            SizedBox(
              width: double.infinity,
              child: FilledButton(
                onPressed: _submitting ? null : _markReady,
                child: _submitting
                    ? const SizedBox(
                        width: 18,
                        height: 18,
                        child: CircularProgressIndicator(strokeWidth: 2),
                      )
                    : const Text('Mark ready'),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Future<void> _markReady() async {
    final api = ref.read(apiClientProvider);

    if (_needsWeight) {
      final actualQty = double.tryParse(_weightController.text.trim());
      if (actualQty == null) return;
      setState(() => _submitting = true);
      try {
        await api.confirmWeight(widget.item.id, actualQty);
        await api.updateOrderItemStatus(widget.item.id, 'ready');
        ref.invalidate(queueProvider);
      } catch (e) {
        if (mounted) {
          ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Failed: $e')));
          setState(() => _submitting = false);
        }
      }
      return;
    }

    setState(() => _submitting = true);
    try {
      await api.updateOrderItemStatus(widget.item.id, 'ready');
      ref.invalidate(queueProvider);
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('Failed: $e')));
        setState(() => _submitting = false);
      }
    }
  }
}
