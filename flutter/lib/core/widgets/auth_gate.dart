import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../providers/auth_provider.dart';
import 'login_screen.dart';

/// Shows the PIN login screen until authProvider has a user, then
/// [authenticated] — the API token lives on the shared ApiClient
/// instance, so nothing else needs to know login happened.
class AuthGate extends ConsumerWidget {
  const AuthGate({super.key, required this.authenticated});

  final Widget authenticated;

  @override
  Widget build(BuildContext context, WidgetRef ref) {
    final isAuthenticated = ref.watch(authProvider.select((s) => s.isAuthenticated));
    return isAuthenticated ? authenticated : const LoginScreen();
  }
}
