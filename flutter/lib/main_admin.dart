import 'package:flutter/material.dart';
import 'package:webview_flutter/webview_flutter.dart';
import 'core/config/app_config.dart';
import 'core/config/flavor_config.dart';

/// Admin doesn't have a native Flutter UI — the Blade dashboard already
/// does everything (staff/tables/menu CRUD, activity log) behind its own
/// session-based PIN login, so this just wraps it full-screen for a phone.
void main() {
  FlavorConfig(flavor: AppFlavor.admin, appName: 'Basha Admin');
  runApp(const AdminApp());
}

class AdminApp extends StatelessWidget {
  const AdminApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Basha Admin',
      theme: ThemeData(useMaterial3: true, colorSchemeSeed: Colors.brown),
      home: const AdminWebViewScreen(),
    );
  }
}

class AdminWebViewScreen extends StatefulWidget {
  const AdminWebViewScreen({super.key});

  @override
  State<AdminWebViewScreen> createState() => _AdminWebViewScreenState();
}

class _AdminWebViewScreenState extends State<AdminWebViewScreen> {
  late final WebViewController _controller;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _controller = WebViewController()
      ..setJavaScriptMode(JavaScriptMode.unrestricted)
      ..setNavigationDelegate(
        NavigationDelegate(
          onPageStarted: (_) => setState(() => _loading = true),
          onPageFinished: (_) => setState(() => _loading = false),
        ),
      )
      ..loadRequest(Uri.parse('${AppConfig.apiBaseUrl}/admin/login'));
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: SafeArea(
        child: Stack(
          children: [
            WebViewWidget(controller: _controller),
            if (_loading) const LinearProgressIndicator(minHeight: 3),
          ],
        ),
      ),
    );
  }
}
