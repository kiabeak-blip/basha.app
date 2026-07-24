import 'package:flutter/material.dart';

/// Single-column, thumb-reachable order entry.
/// Cart + submit live in a bottom sheet so a server holding the
/// phone one-handed can reach them without stretching.
class NewOrderScreen extends StatelessWidget {
  const NewOrderScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('New order')),
      body: Column(
        children: [
          // Category chips: Meat / Cooked / Grocery — filters the list below.
          SizedBox(
            height: 44,
            child: ListView(
              scrollDirection: Axis.horizontal,
              padding: const EdgeInsets.symmetric(horizontal: 12),
              children: const [
                Padding(padding: EdgeInsets.only(right: 8), child: Chip(label: Text('Meat'))),
                Padding(padding: EdgeInsets.only(right: 8), child: Chip(label: Text('Cooked'))),
                Padding(padding: EdgeInsets.only(right: 8), child: Chip(label: Text('Grocery'))),
              ],
            ),
          ),
          const Expanded(
            child: Center(child: Text('Product list — wire to ApiClient.getMenu()')),
          ),
        ],
      ),
      // Bottom sheet holds cart total + submit — always thumb-reachable.
      bottomSheet: Container(
        padding: const EdgeInsets.all(16),
        color: Theme.of(context).colorScheme.surface,
        child: SafeArea(
          top: false,
          child: Row(
            children: [
              const Expanded(child: Text('Est. total: 0 birr')),
              FilledButton(
                onPressed: () {
                  // TODO: ApiClient.createOrder(cartPayload)
                  // Queue locally (Hive) first if offline, sync on reconnect.
                },
                child: const Text('Submit order'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
