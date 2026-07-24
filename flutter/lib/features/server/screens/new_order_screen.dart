import 'package:flutter/material.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../../../core/models/product.dart';
import '../../../core/providers/api_providers.dart';
import '../../../core/providers/auth_provider.dart';
import '../providers/cart_provider.dart';
import '../providers/menu_provider.dart';

/// Single-column, thumb-reachable order entry.
/// Cart + submit live in a bottom sheet so a server holding the
/// phone one-handed can reach them without stretching.
class NewOrderScreen extends ConsumerStatefulWidget {
  const NewOrderScreen({super.key});

  @override
  ConsumerState<NewOrderScreen> createState() => _NewOrderScreenState();
}

class _NewOrderScreenState extends ConsumerState<NewOrderScreen> {
  String? _selectedCategory;
  bool _submitting = false;
  final _tableController = TextEditingController(text: 'Walk-in');

  @override
  void dispose() {
    _tableController.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final menu = ref.watch(menuProvider);
    final cart = ref.watch(cartProvider);

    return Scaffold(
      appBar: AppBar(
        title: const Text('New order'),
        actions: [
          Padding(
            padding: const EdgeInsets.symmetric(horizontal: 12),
            child: Center(
              child: SizedBox(
                width: 140,
                child: TextField(
                  controller: _tableController,
                  textAlign: TextAlign.right,
                  decoration: const InputDecoration(
                    isDense: true,
                    hintText: 'Table / customer',
                    border: InputBorder.none,
                  ),
                ),
              ),
            ),
          ),
        ],
      ),
      body: menu.when(
        loading: () => const Center(child: CircularProgressIndicator()),
        error: (err, _) => Center(child: Text('Failed to load menu: $err')),
        data: (products) {
          final categories = products.map((p) => p.categoryName).toSet().toList();
          final visible = _selectedCategory == null
              ? products
              : products.where((p) => p.categoryName == _selectedCategory).toList();

          return Column(
            children: [
              SizedBox(
                height: 44,
                child: ListView(
                  scrollDirection: Axis.horizontal,
                  padding: const EdgeInsets.symmetric(horizontal: 12),
                  children: categories
                      .map((c) => Padding(
                            padding: const EdgeInsets.only(right: 8),
                            child: ChoiceChip(
                              label: Text(c),
                              selected: _selectedCategory == c,
                              onSelected: (selected) =>
                                  setState(() => _selectedCategory = selected ? c : null),
                            ),
                          ))
                      .toList(),
                ),
              ),
              Expanded(
                child: ListView.builder(
                  padding: const EdgeInsets.only(bottom: 96),
                  itemCount: visible.length,
                  itemBuilder: (context, index) {
                    final product = visible[index];
                    final fromPrice = product.prices.isEmpty
                        ? null
                        : product.prices.map((p) => p.price).reduce((a, b) => a < b ? a : b);
                    return ListTile(
                      title: Text(product.name),
                      subtitle: Text('${product.unitType}'
                          '${fromPrice != null ? ' · from ${fromPrice.toStringAsFixed(0)} birr' : ''}'),
                      trailing: const Icon(Icons.add_circle_outline),
                      onTap: () => _openAddToCartSheet(product),
                    );
                  },
                ),
              ),
            ],
          );
        },
      ),
      bottomSheet: Container(
        padding: const EdgeInsets.all(16),
        color: Theme.of(context).colorScheme.surface,
        child: SafeArea(
          top: false,
          child: Row(
            children: [
              Expanded(
                child: Text(
                  '${cart.length} item${cart.length == 1 ? '' : 's'} · '
                  'Est. total: ${ref.read(cartProvider.notifier).total.toStringAsFixed(0)} birr',
                ),
              ),
              FilledButton(
                onPressed: cart.isEmpty || _submitting ? null : _submitOrder,
                child: _submitting
                    ? const SizedBox(
                        width: 18,
                        height: 18,
                        child: CircularProgressIndicator(strokeWidth: 2),
                      )
                    : const Text('Submit order'),
              ),
            ],
          ),
        ),
      ),
    );
  }

  void _openAddToCartSheet(Product product) {
    ProductPrice selectedPrice = product.prices.first;
    double qty = product.type == 'raw' ? 0.5 : 1;
    String? prepStyle = product.prepStyles.isNotEmpty ? product.prepStyles.first : null;

    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      builder: (context) {
        return StatefulBuilder(
          builder: (context, setSheetState) {
            return Padding(
              padding: EdgeInsets.only(
                left: 16,
                right: 16,
                top: 16,
                bottom: MediaQuery.of(context).viewInsets.bottom + 16,
              ),
              child: Column(
                mainAxisSize: MainAxisSize.min,
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(product.name, style: Theme.of(context).textTheme.titleLarge),
                  const SizedBox(height: 12),
                  if (product.prices.length > 1)
                    Wrap(
                      spacing: 8,
                      children: product.prices
                          .map((p) => ChoiceChip(
                                label: Text('${p.qualityGradeName ?? 'Standard'} · ${p.price.toStringAsFixed(0)}'),
                                selected: selectedPrice.id == p.id,
                                onSelected: (_) => setSheetState(() => selectedPrice = p),
                              ))
                          .toList(),
                    ),
                  if (product.prepStyles.isNotEmpty) ...[
                    const SizedBox(height: 12),
                    Wrap(
                      spacing: 8,
                      children: product.prepStyles
                          .map((style) => ChoiceChip(
                                label: Text(style),
                                selected: prepStyle == style,
                                onSelected: (_) => setSheetState(() => prepStyle = style),
                              ))
                          .toList(),
                    ),
                  ],
                  const SizedBox(height: 12),
                  Row(
                    children: [
                      IconButton(
                        icon: const Icon(Icons.remove_circle_outline),
                        onPressed: () => setSheetState(() => qty = (qty - 0.5).clamp(0.5, 999)),
                      ),
                      Text('${qty.toStringAsFixed(qty % 1 == 0 ? 0 : 2)} ${product.unitType}'),
                      IconButton(
                        icon: const Icon(Icons.add_circle_outline),
                        onPressed: () => setSheetState(() => qty += 0.5),
                      ),
                    ],
                  ),
                  const SizedBox(height: 12),
                  FilledButton(
                    onPressed: () {
                      ref.read(cartProvider.notifier).add(CartItem(
                            product: product,
                            price: selectedPrice,
                            qty: qty,
                            prepStyle: prepStyle,
                          ));
                      Navigator.pop(context);
                    },
                    child: const Text('Add to cart'),
                  ),
                ],
              ),
            );
          },
        );
      },
    );
  }

  Future<void> _submitOrder() async {
    final branchId = ref.read(authProvider).user?.branchId;
    if (branchId == null) return;

    setState(() => _submitting = true);
    try {
      final api = ref.read(apiClientProvider);
      final cartNotifier = ref.read(cartProvider.notifier);
      final response = await api.createOrder({
        'branch_id': branchId,
        'table_or_customer': _tableController.text.trim(),
        'items': ref.read(cartProvider).map((item) => item.toPayload()).toList(),
      });
      cartNotifier.clear();
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Order ${response.data['order_number']} placed!')),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Failed to submit order: $e')),
        );
      }
    } finally {
      if (mounted) setState(() => _submitting = false);
    }
  }
}
