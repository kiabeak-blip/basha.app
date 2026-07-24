class OrderItem {
  final int id;
  final String productName;
  final String unitType; // kg | piece | plate | bundle
  final double targetQty;
  final double? actualQty;
  final String? prepStyle;
  final String station; // butcher | kitchen
  final String itemStatus; // queued | preparing | ready
  final double estimatedLineTotal;
  final double? finalLineTotal;

  OrderItem({
    required this.id,
    required this.productName,
    required this.unitType,
    required this.targetQty,
    this.actualQty,
    this.prepStyle,
    required this.station,
    required this.itemStatus,
    required this.estimatedLineTotal,
    this.finalLineTotal,
  });

  factory OrderItem.fromJson(Map<String, dynamic> json) => OrderItem(
        id: json['id'],
        productName: json['product']['name'],
        unitType: json['unit_type'],
        targetQty: (json['target_qty'] as num).toDouble(),
        actualQty: (json['actual_qty'] as num?)?.toDouble(),
        prepStyle: json['prep_style'],
        station: json['station'],
        itemStatus: json['item_status'],
        estimatedLineTotal: (json['estimated_line_total'] as num).toDouble(),
        finalLineTotal: (json['final_line_total'] as num?)?.toDouble(),
      );
}

class Order {
  final int id;
  final String orderNumber;
  final String status;
  final String paymentStatus;
  final double estimatedTotal;
  final double? finalTotal;
  final List<OrderItem> items;

  Order({
    required this.id,
    required this.orderNumber,
    required this.status,
    required this.paymentStatus,
    required this.estimatedTotal,
    this.finalTotal,
    required this.items,
  });

  factory Order.fromJson(Map<String, dynamic> json) => Order(
        id: json['id'],
        orderNumber: json['order_number'],
        status: json['status'],
        paymentStatus: json['payment_status'],
        estimatedTotal: (json['estimated_total'] as num).toDouble(),
        finalTotal: (json['final_total'] as num?)?.toDouble(),
        items: (json['items'] as List? ?? [])
            .map((e) => OrderItem.fromJson(e))
            .toList(),
      );
}
