# Sistem Informasi PMB — Backend (Laravel)

Sistem backend untuk Pendaftaran Mahasiswa Baru berbasis Laravel 13 + Sanctum + MySQL.

## Persyaratan Sistem

- PHP >= 8.3
- Composer >= 2.x
- MySQL >= 8.0 (atau MariaDB >= 10.6)
- Laragon (opsional, untuk kemudahan)

## Instalasi

```bash
# 1. Clone / masuk ke folder project
cd c:\laragon\www\project_uas\uas_pbb_c030324090_backend

# 2. Install dependency PHP
composer install

# 3. Salin file environment
copy .env.example .env

# 4. Generate application key
php artisan key:generate
```

## Konfigurasi .env

Buka file `.env` dan sesuaikan:

```env
APP_NAME="Sistem PMB"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=uas_pmb
DB_USERNAME=root
DB_PASSWORD=

# Mail (untuk reset password)
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
```

## Migrasi & Seeder

```bash
# Jalankan migrasi
php artisan migrate

# Jalankan seeder (admin + sample data)
php artisan db:seed
```

**Akun default setelah seeder:**
| Role | Email | Password |
|---|---|---|
| Admin | admin@pmb.test | admin123 |
| Mahasiswa (sample) | mahasiswa1@pmb.test — mahasiswa5@pmb.test | password123 |

## Menjalankan Server

```bash
php artisan serve
# Berjalan di http://localhost:8000
```

- **Admin Dashboard (Web):** http://localhost:8000/admin/login
- **API Base URL:** http://localhost:8000/api

## Menjalankan Test

```bash
php artisan test
# Menggunakan SQLite in-memory (tidak perlu setup DB test)
```

## Struktur Folder

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                 # Web controllers (dashboard admin)
│   │   │   ├── AuthController.php
│   │   │   ├── DashboardController.php
│   │   │   └── PendaftarController.php
│   │   └── Api/                   # API controllers (mobile)
│   │       ├── AuthController.php
│   │       └── Biodata/
│   │           ├── ProfileController.php
│   │           ├── AlamatController.php
│   │           ├── OrtuController.php
│   │           ├── SekolahController.php
│   │           ├── BiayaController.php
│   │           ├── SummaryController.php
│   │           └── BiodataHelpers.php
│   ├── Middleware/
│   │   ├── EnsureUserIsAdmin.php
│   │   └── EnsureUserIsMahasiswa.php
│   └── Requests/                  # Form Request validasi
│       ├── RegisterRequest.php
│       ├── LoginRequest.php
│       └── Biodata/
│           ├── ProfileRequest.php
│           ├── AlamatRequest.php
│           ├── OrtuRequest.php
│           ├── SekolahRequest.php
│           └── BiayaRequest.php
├── Models/
│   ├── User.php
│   ├── PendaftarProfile.php       # Auto-generate no_pendaftaran
│   ├── PendaftarAlamat.php
│   ├── PendaftarOrtu.php
│   ├── PendaftarSekolah.php
│   ├── PendaftarBiaya.php
│   └── ActivityLog.php
database/
├── migrations/                    # 7 migration files
├── factories/
│   └── UserFactory.php
└── seeders/
    └── DatabaseSeeder.php
resources/views/admin/             # Blade templates
routes/
├── api.php                        # REST API routes
└── web.php                        # Admin web routes
tests/Feature/
├── AuthTest.php                   # 9 test cases
├── BiodataTest.php                # 12 test cases
└── VerificationTest.php           # 5 test cases
API_DOCUMENTATION.md               # Dokumentasi lengkap API
```

## Dokumentasi API

Lihat file [API_DOCUMENTATION.md](API_DOCUMENTATION.md) untuk daftar lengkap endpoint, request body, dan contoh response.
