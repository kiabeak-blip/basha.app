class DiningTable {
  final int id;
  final String name;

  DiningTable({required this.id, required this.name});

  factory DiningTable.fromJson(Map<String, dynamic> json) => DiningTable(
        id: json['id'],
        name: json['name'],
      );
}
