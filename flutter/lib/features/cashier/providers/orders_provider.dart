import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/order.dart';
import '../../../core/providers/api_providers.dart';
import '../../../core/providers/auth_provider.dart';

final unpaidOrdersProvider = FutureProvider<List<Order>>((ref) async {
  final branchId = ref.watch(authProvider).user?.branchId;
  if (branchId == null) return [];

  final api = ref.watch(apiClientProvider);
  final response = await api.getUnpaidOrders(branchId);
  return (response.data as List).map((e) => Order.fromJson(e)).toList();
});
