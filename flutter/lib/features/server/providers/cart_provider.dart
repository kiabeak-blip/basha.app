import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/product.dart';

class CartItem {
  final Product product;
  final ProductPrice price;
  final double qty;
  final String? prepStyle;
  final String? notes;

  CartItem({
    required this.product,
    required this.price,
    required this.qty,
    this.prepStyle,
    this.notes,
  });

  double get lineTotal => price.price * qty + product.serviceFee;

  Map<String, dynamic> toPayload() => {
        'product_id': product.id,
        if (price.qualityGradeId != null) 'quality_grade_id': price.qualityGradeId,
        'target_qty': qty,
        if (prepStyle != null) 'prep_style': prepStyle,
        if (notes != null && notes!.isNotEmpty) 'notes': notes,
      };
}

class CartNotifier extends StateNotifier<List<CartItem>> {
  CartNotifier() : super([]);

  void add(CartItem item) => state = [...state, item];

  void removeAt(int index) => state = [...state]..removeAt(index);

  void clear() => state = [];

  double get total => state.fold(0, (sum, item) => sum + item.lineTotal);
}

final cartProvider = StateNotifierProvider<CartNotifier, List<CartItem>>(
  (ref) => CartNotifier(),
);
