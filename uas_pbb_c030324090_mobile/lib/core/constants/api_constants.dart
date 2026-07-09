import 'package:flutter/foundation.dart';

/// Konstanta API — ubah baseUrl di sini jika port berubah.
class ApiConstants {
  ApiConstants._();

  /// Base URL backend Laravel.
  /// Otomatis menggunakan localhost jika dijalankan di Web (Chrome),
  /// atau 10.0.2.2 jika di Android Emulator.
  static const String baseUrl = kIsWeb
      ? 'http://127.0.0.1:8000/api'
      : 'http://10.0.2.2:8000/api';

  // Auth endpoints
  static const String register = '/register';
  static const String login = '/login';
  static const String logout = '/logout';
  static const String me = '/me';
  static const String forgotPassword = '/forgot-password';
  static const String resetPassword = '/reset-password';

  // Biodata endpoints
  static const String biodataSummary = '/biodata/summary';
  static const String biodataProfile = '/biodata/profile';
  static const String biodataAlamat = '/biodata/alamat';
  static const String biodataOrtu = '/biodata/ortu';
  static const String biodataSekolah = '/biodata/sekolah';
  static const String biodataBiaya = '/biodata/biaya';
}
