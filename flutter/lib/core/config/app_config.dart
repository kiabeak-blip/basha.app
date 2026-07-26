/// Points at the local `php artisan serve` instance during development.
///
/// - Windows-desktop and Chrome/Edge targets can use 127.0.0.1 since they
///   run on the same machine as the Laravel server.
/// - A real Android phone can't resolve 127.0.0.1 as "this PC" — it needs
///   the dev machine's LAN IP instead, and both devices must be on the
///   same network. Find yours with `ipconfig` (look for the IPv4 address
///   on your Wi-Fi/Ethernet adapter) and start the server with
///   `php artisan serve --host=0.0.0.0` so it accepts LAN connections.
class AppConfig {
  static const String apiBaseUrl = 'http://10.254.1.26:8000';
}
