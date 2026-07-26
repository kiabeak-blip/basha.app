import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'core/config/flavor_config.dart';
import 'core/widgets/auth_gate.dart';
import 'features/server/screens/new_order_screen.dart';

void main() {
  FlavorConfig(flavor: AppFlavor.server, appName: 'Basha Server');
  runApp(const ProviderScope(child: ServerApp()));
}

class ServerApp extends StatelessWidget {
  const ServerApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Basha Server',
      theme: ThemeData(useMaterial3: true, colorSchemeSeed: Colors.green),
      home: const AuthGate(authenticated: NewOrderScreen()),
    );
  }
}
