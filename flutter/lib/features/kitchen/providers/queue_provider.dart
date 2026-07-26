import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/order.dart';
import '../../../core/providers/api_providers.dart';
import '../../../core/providers/auth_provider.dart';

final queueProvider = FutureProvider<List<OrderItem>>((ref) async {
  final branchId = ref.watch(authProvider).user?.branchId;
  if (branchId == null) return [];

  final api = ref.watch(apiClientProvider);
  final response = await api.getKitchenQueue(branchId);
  return (response.data as List).map((e) => OrderItem.fromJson(e)).toList();
});
