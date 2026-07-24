/// Points at the local `php artisan serve` instance during development.
/// Both the Windows-desktop and Chrome/Edge targets can reach this
/// directly since they run on the same machine as the Laravel server.
class AppConfig {
  static const String apiBaseUrl = 'http://127.0.0.1:8000';
}
