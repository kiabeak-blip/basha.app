import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/dining_table.dart';
import '../../../core/providers/api_providers.dart';
import '../../../core/providers/auth_provider.dart';

final tablesProvider = FutureProvider<List<DiningTable>>((ref) async {
  final branchId = ref.watch(authProvider).user?.branchId;
  if (branchId == null) return [];

  final api = ref.watch(apiClientProvider);
  final response = await api.getTables(branchId);
  return (response.data as List).map((e) => DiningTable.fromJson(e)).toList();
});
