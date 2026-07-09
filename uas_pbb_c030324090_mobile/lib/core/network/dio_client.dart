import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import '../constants/api_constants.dart';
import '../constants/storage_constants.dart';

/// Provider untuk FlutterSecureStorage — digunakan di mana saja.
final secureStorageProvider = Provider<FlutterSecureStorage>(
  (ref) => const FlutterSecureStorage(),
);

/// Provider untuk DioClient singleton.
final dioClientProvider = Provider<DioClient>((ref) {
  final storage = ref.watch(secureStorageProvider);
  return DioClient(storage: storage, ref: ref);
});

/// HTTP client wrapper berbasis Dio dengan auth interceptor.
class DioClient {
  late final Dio _dio;
  final FlutterSecureStorage _storage;
  final Ref _ref;

  DioClient({required FlutterSecureStorage storage, required Ref ref})
      : _storage = storage,
        _ref = ref {
    _dio = Dio(
      BaseOptions(
        baseUrl: ApiConstants.baseUrl,
        connectTimeout: const Duration(seconds: 15),
        receiveTimeout: const Duration(seconds: 15),
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
        },
      ),
    );

    _dio.interceptors.add(_AuthInterceptor(storage: _storage, ref: _ref));
  }

  Dio get dio => _dio;

  // Convenience methods
  Future<Response> get(String path, {Map<String, dynamic>? queryParameters}) =>
      _dio.get(path, queryParameters: queryParameters);

  Future<Response> post(String path, {dynamic data}) =>
      _dio.post(path, data: data);

  Future<Response> put(String path, {dynamic data}) =>
      _dio.put(path, data: data);

  Future<Response> patch(String path, {dynamic data}) =>
      _dio.patch(path, data: data);

  Future<Response> delete(String path) => _dio.delete(path);
}

/// Interceptor yang otomatis:
/// 1. Menyisipkan Bearer token ke setiap request.
/// 2. Auto-logout jika API return 401 Unauthenticated.
class _AuthInterceptor extends Interceptor {
  final FlutterSecureStorage _storage;

  _AuthInterceptor({required FlutterSecureStorage storage, required Ref ref})
      : _storage = storage;

  @override
  void onRequest(RequestOptions options, RequestInterceptorHandler handler) async {
    final token = await _storage.read(key: StorageConstants.authToken);
    if (token != null && token.isNotEmpty) {
      options.headers['Authorization'] = 'Bearer $token';
    }
    handler.next(options);
  }

  @override
  void onError(DioException err, ErrorInterceptorHandler handler) async {
    if (err.response?.statusCode == 401) {
      // Token expired or invalid — clear storage and let UI handle redirect
      await _storage.delete(key: StorageConstants.authToken);
      await _storage.delete(key: StorageConstants.userData);
    }
    handler.next(err);
  }
}
