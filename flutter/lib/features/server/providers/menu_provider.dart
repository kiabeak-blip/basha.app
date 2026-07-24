import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/product.dart';
import '../../../core/providers/api_providers.dart';

final menuProvider = FutureProvider<List<Product>>((ref) async {
  final api = ref.watch(apiClientProvider);
  final response = await api.getMenu();
  return (response.data as List).map((e) => Product.fromJson(e)).toList();
});
