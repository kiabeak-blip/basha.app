import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../api/api_client.dart';
import '../config/app_config.dart';

/// One ApiClient instance per app run — AuthController calls
/// [ApiClient.setToken] on it once login succeeds.
final apiClientProvider = Provider<ApiClient>((ref) {
  return ApiClient(AppConfig.apiBaseUrl);
});
