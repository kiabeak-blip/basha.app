// Laravel's `decimal` casts serialize to JSON as strings (e.g. "1.50"),
// not numbers — every decimal field from the API has to go through this.
double _num(dynamic value) => double.parse(value.toString());
double? _numOrNull(dynamic value) => value == null ? null : _num(value);

class OrderItem {
  final int id;
  final int orderId;
  final String? orderNumber;
  final String? tableOrCustomer;
  final String productName;
  final String unitType; // kg | piece | plate | bundle
  final double targetQty;
  final double? actualQty;
  final String? prepStyle;
  final String? notes;
  final String station; // butcher | kitchen
  final String itemStatus; // queued | preparing | ready
  final double estimatedLineTotal;
  final double? finalLineTotal;

  OrderItem({
    required this.id,
    required this.orderId,
    this.orderNumber,
    this.tableOrCustomer,
    required this.productName,
    required this.unitType,
    required this.targetQty,
    this.actualQty,
    this.prepStyle,
    this.notes,
    required this.station,
    required this.itemStatus,
    required this.estimatedLineTotal,
    this.finalLineTotal,
  });

  factory OrderItem.fromJson(Map<String, dynamic> json) => OrderItem(
        id: json['id'],
        orderId: json['order_id'],
        orderNumber: json['order']?['order_number'],
        tableOrCustomer: json['order']?['table_or_customer'],
        productName: json['product']['name'],
        unitType: json['unit_type'],
        targetQty: _num(json['target_qty']),
        actualQty: _numOrNull(json['actual_qty']),
        prepStyle: json['prep_style'],
        notes: json['notes'],
        station: json['station'],
        itemStatus: json['item_status'],
        estimatedLineTotal: _num(json['estimated_line_total']),
        finalLineTotal: _numOrNull(json['final_line_total']),
      );
}

class Order {
  final int id;
  final String orderNumber;
  final String? tableOrCustomer;
  final String status;
  final String paymentStatus;
  final double estimatedTotal;
  final double? finalTotal;
  final List<OrderItem> items;

  Order({
    required this.id,
    required this.orderNumber,
    this.tableOrCustomer,
    required this.status,
    required this.paymentStatus,
    required this.estimatedTotal,
    this.finalTotal,
    required this.items,
  });

  // Cashier only knows the confirmed final total once every raw item has
  // been weighed — until then, charge against the estimate.
  double get dueAmount => finalTotal ?? estimatedTotal;

  factory Order.fromJson(Map<String, dynamic> json) => Order(
        id: json['id'],
        orderNumber: json['order_number'],
        tableOrCustomer: json['table_or_customer'],
        status: json['status'],
        paymentStatus: json['payment_status'],
        estimatedTotal: _num(json['estimated_total']),
        finalTotal: _numOrNull(json['final_total']),
        items: (json['items'] as List? ?? [])
            .map((e) => OrderItem.fromJson(e))
            .toList(),
      );
}
