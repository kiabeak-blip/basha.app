import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import '../models/auth_user.dart';
import 'api_providers.dart';

class AuthState {
  final bool isLoading;
  final String? error;
  final AuthUser? user;

  const AuthState({this.isLoading = false, this.error, this.user});

  bool get isAuthenticated => user != null;

  AuthState copyWith({bool? isLoading, String? error, AuthUser? user}) =>
      AuthState(
        isLoading: isLoading ?? this.isLoading,
        error: error,
        user: user ?? this.user,
      );
}

class AuthController extends StateNotifier<AuthState> {
  AuthController(this._ref) : super(const AuthState());

  final Ref _ref;

  Future<void> login(int branchId, String pinCode) async {
    state = state.copyWith(isLoading: true, error: null);
    try {
      final api = _ref.read(apiClientProvider);
      final response = await api.login(branchId, pinCode);
      final token = response.data['token'] as String;
      api.setToken(token);
      state = AuthState(user: AuthUser.fromJson(response.data['user']));
    } on DioException catch (e) {
      final errors = e.response?.data?['errors'] as Map?;
      final message = errors?.values.first?.first ??
          e.response?.data?['message'] ??
          'Login failed — check the server is running.';
      state = state.copyWith(isLoading: false, error: message.toString());
    }
  }
}

final authProvider = StateNotifierProvider<AuthController, AuthState>(
  (ref) => AuthController(ref),
);
