import 'package:dio/dio.dart';

/// Thin wrapper around Dio, shared by all three flavors.
/// Each flavor's providers call the same client — only the
/// endpoints they use differ (e.g. cashier never calls createOrder).
class ApiClient {
  ApiClient(this.baseUrl, {String? authToken})
      : dio = Dio(BaseOptions(baseUrl: baseUrl, connectTimeout: const Duration(seconds: 10))) {
    if (authToken != null) {
      dio.options.headers['Authorization'] = 'Bearer $authToken';
    }
  }

  final String baseUrl;
  final Dio dio;

  void setToken(String token) {
    dio.options.headers['Authorization'] = 'Bearer $token';
  }

  Future<Response> login(int branchId, String pinCode) => dio.post(
        '/api/login',
        data: {'branch_id': branchId, 'pin_code': pinCode},
      );

  Future<Response> getMenu() => dio.get('/api/products');

  Future<Response> getTables(int branchId) =>
      dio.get('/api/tables', queryParameters: {'branch_id': branchId});

  Future<Response> getKitchenQueue(int branchId) =>
      dio.get('/api/order-items', queryParameters: {'branch_id': branchId});

  Future<Response> createOrder(Map<String, dynamic> payload) =>
      dio.post('/api/orders', data: payload);

  Future<Response> getUnpaidOrders(int branchId) =>
      dio.get('/api/orders', queryParameters: {'branch_id': branchId});

  Future<Response> updateOrderItemStatus(int itemId, String status) =>
      dio.patch('/api/order-items/$itemId', data: {'item_status': status});

  Future<Response> confirmWeight(int itemId, double actualQty) => dio.post(
        '/api/order-items/$itemId/confirm-weight',
        data: {'actual_qty': actualQty},
      );

  Future<Response> recordPayment(int orderId, String method, double amount) => dio.post(
        '/api/orders/$orderId/payments',
        data: {'method': method, 'amount': amount},
      );
}
