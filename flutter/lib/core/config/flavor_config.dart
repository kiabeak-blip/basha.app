enum AppFlavor { server, kitchen, cashier }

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
}
