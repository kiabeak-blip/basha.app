import 'package:flutter/material.dart';

/// Landscape, card-based queue. Large touch targets since staff
/// often have wet or gloved hands mid-prep. Sorted oldest-first;
/// wire a color tier (green -> amber -> red) once you add wait-time.
class KitchenQueueScreen extends StatelessWidget {
  const KitchenQueueScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Kitchen queue')),
      body: GridView.builder(
        padding: const EdgeInsets.all(16),
        gridDelegate: const SliverGridDelegateWithFixedCrossAxisCount(
          crossAxisCount: 3,
          mainAxisSpacing: 16,
          crossAxisSpacing: 16,
          childAspectRatio: 0.9,
        ),
        itemCount: 0, // wire to a StreamProvider fed by SocketService.events
        itemBuilder: (context, index) => const OrderCard(),
      ),
    );
  }
}

class OrderCard extends StatelessWidget {
  const OrderCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(12),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('#014', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 18)),
            const SizedBox(height: 8),
            const Expanded(child: Text('Beef, premium — target 1.2kg\nGrill, medium spice')),
            // Weight field only unlocks once order is "received" — prevents
            // marking ready before a raw item is actually weighed.
            const TextField(
              decoration: InputDecoration(labelText: 'Actual weight (kg)', isDense: true),
              keyboardType: TextInputType.number,
            ),
            const SizedBox(height: 8),
            SizedBox(
              width: double.infinity,
              child: FilledButton(
                onPressed: () {
                  // TODO: ApiClient.confirmWeight(itemId, actualQty)
                  // then ApiClient.updateOrderItemStatus(itemId, 'ready')
                },
                child: const Text('Mark ready'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
