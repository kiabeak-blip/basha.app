import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'core/config/flavor_config.dart';
import 'core/widgets/auth_gate.dart';
import 'features/kitchen/screens/kitchen_queue_screen.dart';

void main() {
  FlavorConfig(flavor: AppFlavor.kitchen, appName: 'Basha Kitchen');
  // Tablet is mounted landscape on the wall — lock orientation.
  SystemChrome.setPreferredOrientations([
    DeviceOrientation.landscapeLeft,
    DeviceOrientation.landscapeRight,
  ]);
  runApp(const ProviderScope(child: KitchenApp()));
}

class KitchenApp extends StatelessWidget {
  const KitchenApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Basha Kitchen',
      theme: ThemeData(useMaterial3: true, colorSchemeSeed: Colors.teal),
      home: const AuthGate(authenticated: KitchenQueueScreen()),
    );
  }
}
