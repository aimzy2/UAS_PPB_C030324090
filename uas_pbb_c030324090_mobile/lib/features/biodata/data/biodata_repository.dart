import 'package:dio/dio.dart';
import 'package:flutter_riverpod/flutter_riverpod.dart';

import '../../../core/constants/api_constants.dart';
import '../../../core/network/dio_client.dart';

final biodataRepositoryProvider = Provider<BiodataRepository>((ref) {
  return BiodataRepository(dioClient: ref.watch(dioClientProvider));
});

class BiodataRepository {
  final DioClient _dioClient;

  BiodataRepository({required DioClient dioClient}) : _dioClient = dioClient;

  /// GET /api/biodata/summary — progress bar + status verifikasi
  Future<Map<String, dynamic>> getSummary() async {
    try {
      final response = await _dioClient.get(ApiConstants.biodataSummary);
      return response.data['data'];
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  /// GET /api/biodata/{tab}
  Future<Map<String, dynamic>?> getTab(String tab) async {
    try {
      final endpoint = _tabEndpoint(tab);
      final response = await _dioClient.get(endpoint);
      return response.data['data'] as Map<String, dynamic>?;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  /// PUT /api/biodata/{tab}
  Future<Map<String, dynamic>> saveTab(String tab, Map<String, dynamic> data) async {
    try {
      final endpoint = _tabEndpoint(tab);
      final response = await _dioClient.put(endpoint, data: data);
      return response.data;
    } on DioException catch (e) {
      throw _handleError(e);
    }
  }

  String _tabEndpoint(String tab) {
    switch (tab) {
      case 'profile':
        return ApiConstants.biodataProfile;
      case 'alamat':
        return ApiConstants.biodataAlamat;
      case 'ortu':
        return ApiConstants.biodataOrtu;
      case 'sekolah':
        return ApiConstants.biodataSekolah;
      case 'biaya':
        return ApiConstants.biodataBiaya;
      default:
        throw ArgumentError('Tab tidak dikenal: $tab');
    }
  }

  String _handleError(DioException e) {
    if (e.response != null) {
      final data = e.response!.data;
      if (data is Map<String, dynamic>) {
        if (data.containsKey('errors')) {
          final errors = data['errors'] as Map<String, dynamic>;
          final messages = <String>[];
          errors.forEach((_, value) {
            if (value is List) messages.addAll(value.cast<String>());
          });
          return messages.join('\n');
        }
        if (data.containsKey('message')) return data['message'] as String;
      }
      return 'Error ${e.response!.statusCode}';
    }
    if (e.type == DioExceptionType.connectionTimeout ||
        e.type == DioExceptionType.receiveTimeout) {
      return 'Koneksi timeout. Periksa jaringan Anda.';
    }
    if (e.type == DioExceptionType.connectionError) {
      return 'Tidak dapat terhubung ke server.';
    }
    return 'Terjadi kesalahan jaringan.';
  }
}
