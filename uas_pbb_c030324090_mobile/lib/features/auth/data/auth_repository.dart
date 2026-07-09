import 'dart:convert';
import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';
import 'package:flutter_secure_storage/flutter_secure_storage.dart';

import '../../../core/constants/api_constants.dart';
import '../../../core/constants/storage_constants.dart';
import '../../../core/network/dio_client.dart';

/// Provider untuk AuthRepository.
final authRepositoryProvider = Provider<AuthRepository>((ref) {
  return AuthRepository(
    dioClient: ref.watch(dioClientProvider),
    storage: ref.watch(secureStorageProvider),
  );
});

/// Repository yang menangani semua operasi autentikasi.
class AuthRepository {
  final DioClient _dioClient;
  final FlutterSecureStorage _storage;

  AuthRepository({
    required DioClient dioClient,
    required FlutterSecureStorage storage,
  })  : _dioClient = dioClient,
        _storage = storage;

  /// POST /api/register
  Future<Map<String, dynamic>> register({
    required String name,
    required String email,
    required String password,
    required String passwordConfirmation,
  }) async {
    try {
      final response = await _dioClient.post(
        ApiConstants.register,
        data: {
          'name': name,
          'email': email,
          'password': password,
          'password_confirmation': passwordConfirmation,
        },
      );

      final data = response.data['data'];
      await _saveAuth(data['token'], data['user']);

      return response.data;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  /// POST /api/login
  Future<Map<String, dynamic>> login({
    required String email,
    required String password,
  }) async {
    try {
      final response = await _dioClient.post(
        ApiConstants.login,
        data: {
          'email': email,
          'password': password,
        },
      );

      final data = response.data['data'];
      await _saveAuth(data['token'], data['user']);

      return response.data;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  /// POST /api/logout
  Future<void> logout() async {
    try {
      await _dioClient.post(ApiConstants.logout);
    } catch (_) {
      // Tetap clear storage meskipun API gagal
    } finally {
      await _storage.delete(key: StorageConstants.authToken);
      await _storage.delete(key: StorageConstants.userData);
    }
  }

  /// GET /api/me
  Future<Map<String, dynamic>> getMe() async {
    try {
      final response = await _dioClient.get(ApiConstants.me);
      return response.data['data'];
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  /// Cek apakah user sudah login (ada token tersimpan).
  Future<bool> isLoggedIn() async {
    final token = await _storage.read(key: StorageConstants.authToken);
    return token != null && token.isNotEmpty;
  }

  /// Ambil user data dari storage.
  Future<Map<String, dynamic>?> getSavedUser() async {
    final userData = await _storage.read(key: StorageConstants.userData);
    if (userData != null) {
      return jsonDecode(userData) as Map<String, dynamic>;
    }
    return null;
  }

  /// Simpan token & user ke secure storage.
  Future<void> _saveAuth(String token, Map<String, dynamic> user) async {
    await _storage.write(key: StorageConstants.authToken, value: token);
    await _storage.write(key: StorageConstants.userData, value: jsonEncode(user));
  }

  /// Extract error message dari DioException.
  String _handleError(DioException e) {
    if (e.response != null) {
      final data = e.response!.data;
      if (data is Map<String, dynamic>) {
        // Cek validation errors (422)
        if (data.containsKey('errors')) {
          final errors = data['errors'] as Map<String, dynamic>;
          final messages = <String>[];
          errors.forEach((_, value) {
            if (value is List) {
              messages.addAll(value.cast<String>());
            }
          });
          return messages.join('\n');
        }
        // Cek message field
        if (data.containsKey('message')) {
          return data['message'] as String;
        }
      }
      return 'Error ${e.response!.statusCode}';
    }
    if (e.type == DioExceptionType.connectionTimeout ||
        e.type == DioExceptionType.receiveTimeout) {
      return 'Koneksi timeout. Periksa jaringan Anda.';
    }
    if (e.type == DioExceptionType.connectionError) {
      return 'Tidak dapat terhubung ke server. Pastikan backend berjalan.';
    }
    return 'Terjadi kesalahan jaringan.';
  }
}
