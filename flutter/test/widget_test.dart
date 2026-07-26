import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_test/flutter_test.dart';

import 'package:basha_app/core/config/flavor_config.dart';
import 'package:basha_app/main_server.dart';

void main() {
  testWidgets('Server flavor boots to the login screen', (tester) async {
    FlavorConfig(flavor: AppFlavor.server, appName: 'Basha Server');
    await tester.pumpWidget(const ProviderScope(child: ServerApp()));
    await tester.pump();

    expect(find.text('Basha Server'), findsOneWidget);
    expect(find.text('Log in'), findsOneWidget);
  });
}
