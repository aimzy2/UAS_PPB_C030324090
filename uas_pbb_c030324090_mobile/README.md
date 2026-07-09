# Sistem Informasi PMB — Mobile (Flutter)

Aplikasi mobile untuk Pendaftaran Mahasiswa Baru berbasis Flutter + Riverpod + Dio + Sanctum Auth.

## Persyaratan Sistem

- Flutter SDK >= 3.10.x
- Dart SDK >= 3.10.x
- Android Studio / VS Code
- Android emulator atau device fisik
- Backend Laravel sudah berjalan

## Instalasi

```bash
# 1. Masuk ke folder project
cd c:\laragon\www\project_uas\uas_pbb_c030324090_mobile

# 2. Install dependency Dart
flutter pub get

# 3. (Opsional) Enable Developer Mode untuk Windows symlinks
start ms-settings:developers
```

## Konfigurasi API

Edit file `lib/core/constants/api_constants.dart`:

```dart
// Untuk Android emulator → host machine
static const String baseUrl = 'http://10.0.2.2:8000/api';

// Untuk device fisik (ganti dengan IP komputer)
// static const String baseUrl = 'http://192.168.1.xxx:8000/api';

// Untuk iOS simulator
// static const String baseUrl = 'http://localhost:8000/api';
```

## Menjalankan

```bash
# Pastikan backend berjalan di terminal terpisah:
# cd ..\uas_pbb_c030324090_backend && php artisan serve

# Jalankan app
flutter run

# Atau pilih device spesifik
flutter run -d chrome     # Web
flutter run -d emulator   # Android emulator
```

## Menjalankan Analisis

```bash
flutter analyze
# Expected: No issues found!
```

## Struktur Folder

```
lib/
├── main.dart                              # Entry point + ProviderScope
├── core/
│   ├── constants/
│   │   ├── api_constants.dart             # Base URL + endpoint paths
│   │   └── storage_constants.dart         # Secure storage keys
│   ├── network/
│   │   └── dio_client.dart                # Dio HTTP + AuthInterceptor
│   ├── router/
│   │   └── app_router.dart                # GoRouter: 5 routes
│   └── theme/
│       └── app_theme.dart                 # Colors, TextTheme, Buttons, Inputs
├── features/
│   ├── auth/
│   │   ├── data/
│   │   │   └── auth_repository.dart       # register, login, logout, me
│   │   ├── providers/
│   │   │   └── auth_provider.dart         # StateNotifier + AuthState
│   │   └── screens/
│   │       ├── splash_screen.dart         # Auto-check login + redirect
│   │       ├── login_screen.dart          # Email/password form
│   │       └── register_screen.dart       # 4-field + success dialog
│   ├── biodata/
│   │   ├── data/
│   │   │   └── biodata_repository.dart    # GET/PUT 5 tabs + summary
│   │   ├── providers/
│   │   │   └── biodata_provider.dart      # Summary, TabData, Save notifiers
│   │   └── screens/
│   │       ├── biodata_screen.dart        # TabBar + progress + status badge
│   │       └── tabs/
│   │           ├── profile_tab.dart       # 10 fields + date picker + dropdowns
│   │           ├── alamat_tab.dart        # 6 fields
│   │           ├── ortu_tab.dart          # 6 fields
│   │           ├── sekolah_tab.dart       # 4 fields
│   │           └── biaya_tab.dart         # 2 fields (dropdown + numeric)
│   └── dashboard/
│       └── screens/
│           └── dashboard_screen.dart      # Welcome card + progress + nav
└── shared/
    └── widgets/
        └── form_widgets.dart              # PmbTextField, PmbDropdown, etc.
```

## Dependencies

| Package | Fungsi |
|---|---|
| `dio` | HTTP client + interceptors |
| `flutter_riverpod` | State management |
| `flutter_secure_storage` | Token storage terenkripsi |
| `go_router` | Declarative routing |
| `google_fonts` | Font Inter |

## Alur Navigasi

```
Splash (/) → cek token → ada? → Dashboard (/dashboard)
                        → tidak? → Login (/login)
Login → sukses → Dashboard
Login → tap "Daftar" → Register (/register)
Register → sukses → Dialog No. Pendaftaran → Dashboard
Dashboard → "Isi Formulir" → Biodata (/biodata)
Biodata → 5 tabs (Profile, Alamat, Ortu, Sekolah, Biaya)
Dashboard → logout → Login
```
