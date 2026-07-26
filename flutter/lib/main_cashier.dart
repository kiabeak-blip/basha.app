import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'core/config/flavor_config.dart';
import 'core/widgets/auth_gate.dart';
import 'features/cashier/screens/cashier_screen.dart';

void main() {
  FlavorConfig(flavor: AppFlavor.cashier, appName: 'Basha Cashier');
  SystemChrome.setPreferredOrientations([
    DeviceOrientation.landscapeLeft,
    DeviceOrientation.landscapeRight,
  ]);
  runApp(const ProviderScope(child: CashierApp()));
}

class CashierApp extends StatelessWidget {
  const CashierApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Basha Cashier',
      theme: ThemeData(useMaterial3: true, colorSchemeSeed: Colors.amber),
      home: const AuthGate(authenticated: CashierScreen()),
    );
  }
}
