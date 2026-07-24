class ProductPrice {
  final int id;
  final int? qualityGradeId;
  final String? qualityGradeName;
  final double price;

  ProductPrice({
    required this.id,
    this.qualityGradeId,
    this.qualityGradeName,
    required this.price,
  });

  factory ProductPrice.fromJson(Map<String, dynamic> json) => ProductPrice(
        id: json['id'],
        qualityGradeId: json['quality_grade_id'],
        qualityGradeName: json['quality_grade']?['name'],
        price: double.parse(json['price'].toString()),
      );
}

class Product {
  final int id;
  final String name;
  final String categoryName;
  final String type; // raw | prepared | menu
  final String unitType; // kg | piece | plate | bundle
  final List<String> prepStyles;
  final double serviceFee;
  final List<ProductPrice> prices;

  Product({
    required this.id,
    required this.name,
    required this.categoryName,
    required this.type,
    required this.unitType,
    required this.prepStyles,
    required this.serviceFee,
    required this.prices,
  });

  factory Product.fromJson(Map<String, dynamic> json) => Product(
        id: json['id'],
        name: json['name'],
        categoryName: json['category']?['name'] ?? '',
        type: json['type'],
        unitType: json['unit_type'],
        prepStyles: (json['prep_styles'] as List? ?? []).cast<String>(),
        serviceFee: double.parse((json['service_fee'] ?? 0).toString()),
        prices: (json['prices'] as List? ?? [])
            .map((e) => ProductPrice.fromJson(e))
            .toList(),
      );
}
