class AuthUser {
  final int id;
  final String name;
  final String role;
  final int branchId;
  final String branchName;

  AuthUser({
    required this.id,
    required this.name,
    required this.role,
    required this.branchId,
    required this.branchName,
  });

  factory AuthUser.fromJson(Map<String, dynamic> json) => AuthUser(
        id: json['id'],
        name: json['name'],
        role: json['role'],
        branchId: json['branch_id'],
        branchName: json['branch']?['name'] ?? '',
      );
}
