enum AppFlavor { server, kitchen, cashier, admin }

/// Holds which flavor this build is, set once in main_*.dart before runApp().
/// Screens and providers read this to decide layout (phone vs tablet)
/// and which features to expose.
class FlavorConfig {
  final AppFlavor flavor;
  final String appName;

  static FlavorConfig? _instance;

  factory FlavorConfig({required AppFlavor flavor, required String appName}) {
    _instance ??= FlavorConfig._internal(flavor, appName);
    return _instance!;
  }

  FlavorConfig._internal(this.flavor, this.appName);

  static FlavorConfig get instance {
    assert(_instance != null, 'FlavorConfig not initialized — call it in main_*.dart first');
    return _instance!;
  }

  static bool get isServer => instance.flavor == AppFlavor.server;
  static bool get isKitchen => instance.flavor == AppFlavor.kitchen;
  static bool get isCashier => instance.flavor == AppFlavor.cashier;
  static bool get isAdmin => instance.flavor == AppFlavor.admin;

  /// The staff `role` (matches the API's `users.role` enum) this flavor's
  /// device is meant for — a PIN belonging to a different role shouldn't
  /// be able to log into it, even though the API itself doesn't care which
  /// app is calling it. Admin is a WebView wrapper around the session-based
  /// Blade dashboard, which enforces its own role check server-side, so
  /// this is never consulted for it.
  static String get expectedRole => switch (instance.flavor) {
        AppFlavor.server => 'server',
        AppFlavor.kitchen => 'kitchen',
        AppFlavor.cashier => 'cashier',
        AppFlavor.admin => 'admin',
      };
}
