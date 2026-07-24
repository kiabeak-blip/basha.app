import 'package:flutter/material.dart';

/// Shows estimated total until the kitchen confirms final weight,
/// then flips to the confirmed final total — cashier never charges
/// an unconfirmed number.
class CashierScreen extends StatelessWidget {
  const CashierScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Cashier')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: const [
          PaymentCard(),
        ],
      ),
    );
  }
}

class PaymentCard extends StatelessWidget {
  const PaymentCard({super.key});

  @override
  Widget build(BuildContext context) {
    return Card(
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            const Text('#014', style: TextStyle(fontWeight: FontWeight.w600, fontSize: 20)),
            const SizedBox(height: 4),
            const Text('Awaiting kitchen', style: TextStyle(color: Colors.grey)),
            const SizedBox(height: 12),
            const Text('870 birr (estimate)', style: TextStyle(fontSize: 24)),
            const SizedBox(height: 16),
            Row(
              children: [
                Expanded(
                  child: OutlinedButton(
                    onPressed: () {
                      // TODO: ApiClient.recordPayment(orderId, 'telebirr', amount)
                    },
                    child: const Text('Telebirr'),
                  ),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: OutlinedButton(onPressed: () {}, child: const Text('CBE Birr')),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: OutlinedButton(onPressed: () {}, child: const Text('Cash')),
                ),
              ],
            ),
            const SizedBox(height: 12),
            SizedBox(
              width: double.infinity,
              child: FilledButton(
                onPressed: null, // enabled once a payment method + final total are set
                child: const Text('Mark paid'),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
