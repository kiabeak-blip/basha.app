import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'core/config/flavor_config.dart';
import 'core/providers/auth_provider.dart';
import 'features/server/screens/login_screen.dart';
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
      home: const AuthGate(),
    );
  }
}

/// Shows the PIN login screen until authProvider has a user, then the
/// real order screen — the API token lives on the shared ApiClient
/// instance, so nothing else needs to know login happened.
class AuthGate extends ConsumerWidget {
  const AuthGate({super.key});

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final isAuthenticated = ref.watch(authProvider.select((s) => s.isAuthenticated));
    return isAuthenticated ? const NewOrderScreen() : const LoginScreen();
  }
}
