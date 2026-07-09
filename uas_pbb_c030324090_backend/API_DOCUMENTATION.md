# API Documentation — Sistem Informasi PMB

**Base URL:** `http://localhost:8000/api`

**Authentication:** Laravel Sanctum (Bearer Token)
- Kirim header: `Authorization: Bearer {token}` untuk endpoint yang dilindungi
- Kirim header: `Accept: application/json` untuk semua request

**Format Response Standar:**
```json
{
    "message": "Deskripsi hasil operasi.",
    "data": { ... }
}
```

**Error Response (422 Validation):**
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "field_name": ["Pesan error untuk field ini."]
    }
}
```

---

## 1. Autentikasi (FR-01 — FR-06)

### POST `/register`
Registrasi akun mahasiswa baru.

**Request Body:**
| Field | Tipe | Wajib | Validasi |
|---|---|---|---|
| name | string | ✅ | min:2 |
| email | string | ✅ | email, unique:users |
| password | string | ✅ | min:8, mengandung huruf + angka |
| password_confirmation | string | ✅ | sama dengan password |

**Response 201:**
```json
{
    "message": "Registrasi berhasil.",
    "data": {
        "user": { "id": 1, "name": "Budi", "email": "budi@mail.com", "role": "mahasiswa" },
        "no_pendaftaran": "PMB-2026-00001",
        "token": "1|abcdef123456..."
    }
}
```

---

### POST `/login`
Login dan dapatkan token Sanctum.

**Rate Limit:** 5 request/menit per IP (FR-06)

**Request Body:**
| Field | Tipe | Wajib |
|---|---|---|
| email | string | ✅ |
| password | string | ✅ |

**Response 200:**
```json
{
    "message": "Login berhasil.",
    "data": {
        "user": { "id": 1, "name": "Budi", "email": "budi@mail.com", "role": "mahasiswa" },
        "token": "2|xyz789..."
    }
}
```

**Response 422 (gagal):**
```json
{
    "message": "The given data was invalid.",
    "errors": { "email": ["Email atau password salah."] }
}
```

---

### POST `/logout` 🔒
Revoke token yang sedang digunakan.

**Headers:** `Authorization: Bearer {token}`

**Response 200:**
```json
{
    "message": "Logout berhasil."
}
```

---

### GET `/me` 🔒
Ambil data user + persentase kelengkapan per tab.

**Response 200:**
```json
{
    "data": {
        "user": { "id": 1, "name": "Budi", "email": "budi@mail.com", "role": "mahasiswa" },
        "profile": { "no_pendaftaran": "PMB-2026-00001", "status_verifikasi": "menunggu", ... },
        "completeness": {
            "tabs": {
                "profile": { "percentage": 88.9, "filled": 8, "total": 10 },
                "alamat": { "percentage": 0.0, "filled": 0, "total": 6 },
                ...
            },
            "total_percentage": 17.8,
            "completed_tabs": 0,
            "total_tabs": 5
        }
    }
}
```

---

### POST `/forgot-password`
Kirim link reset password via email.

**Request Body:**
| Field | Tipe | Wajib |
|---|---|---|
| email | string | ✅ |

**Response 200:**
```json
{ "message": "Link reset password telah dikirim ke email Anda." }
```

---

### POST `/reset-password`
Reset password menggunakan token dari email.

**Request Body:**
| Field | Tipe | Wajib | Validasi |
|---|---|---|---|
| token | string | ✅ | dari email |
| email | string | ✅ | |
| password | string | ✅ | min:8, huruf+angka |
| password_confirmation | string | ✅ | |

**Response 200:**
```json
{ "message": "Password berhasil direset. Silakan login kembali." }
```

---

## 2. Biodata — Multi-Tab (FR-07 — FR-11)

Semua endpoint biodata memerlukan `auth:sanctum` + role `mahasiswa`.

### GET `/biodata/summary` 🔒
Progress keseluruhan (FR-08).

**Response 200:**
```json
{
    "data": {
        "no_pendaftaran": "PMB-2026-00001",
        "status_verifikasi": "menunggu",
        "tabs": {
            "profile": { "status": "lengkap", "percentage": 100.0, "filled": 9, "total": 9, "missing": [] },
            "alamat": { "status": "belum_lengkap", "percentage": 66.7, "filled": 4, "total": 6, "missing": ["provinsi","kode_pos"] },
            "ortu": { "status": "belum_diisi", "percentage": 0.0, "filled": 0, "total": 6, "missing": ["..."] },
            "sekolah": { "status": "belum_diisi", "percentage": 0.0, "filled": 0, "total": 4, "missing": ["..."] },
            "biaya": { "status": "belum_diisi", "percentage": 0.0, "filled": 0, "total": 2, "missing": ["..."] }
        },
        "total_percentage": 33.3,
        "completed_tabs": 1,
        "total_tabs": 5,
        "is_complete": false
    }
}
```

---

### GET `/biodata/profile` 🔒
### PUT `/biodata/profile` 🔒

**Request Body (PUT):**
| Field | Tipe | Validasi |
|---|---|---|
| nisn | string | 10 digit numerik |
| nama | string | wajib |
| nik | string | 16 digit numerik |
| npwp | string | opsional |
| tempat_lahir | string | |
| tanggal_lahir | date | format Y-m-d, sebelum hari ini |
| agama | string | |
| jenis_kelamin | enum | L / P |
| golongan_darah | string | |
| no_hp | string | format 08xxxxxxxxxx (10-13 digit) |

**Response 200:**
```json
{
    "message": "Data profile berhasil disimpan.",
    "data": { "id": 1, "user_id": 1, "nama": "Budi", ... }
}
```

**Response 403 (diverifikasi, FR-10):**
```json
{
    "message": "Data Anda sudah diverifikasi dan tidak dapat diubah."
}
```

---

### GET `/biodata/alamat` 🔒
### PUT `/biodata/alamat` 🔒

**Request Body (PUT):**
| Field | Tipe |
|---|---|
| alamat_lengkap | text |
| rt_rw | string |
| kecamatan | string |
| kabupaten_kota | string |
| provinsi | string |
| kode_pos | string (5 digit) |

---

### GET `/biodata/ortu` 🔒
### PUT `/biodata/ortu` 🔒

**Request Body (PUT):**
| Field | Tipe |
|---|---|
| nama_ayah | string |
| nama_ibu | string |
| pekerjaan_ayah | string |
| pekerjaan_ibu | string |
| penghasilan | decimal |
| no_hp_wali | string (format 08xxx) |

---

### GET `/biodata/sekolah` 🔒
### PUT `/biodata/sekolah` 🔒

**Request Body (PUT):**
| Field | Tipe | Validasi |
|---|---|---|
| asal_sekolah | string | |
| jurusan | string | |
| tahun_lulus | year | 2000-2030 |
| nilai_rata_rata | decimal | 0-100 |

---

### GET `/biodata/biaya` 🔒
### PUT `/biodata/biaya` 🔒

**Request Body (PUT):**
| Field | Tipe | Validasi |
|---|---|---|
| rencana_tinggal | enum | kos, kontrak, rumah_ortu, asrama |
| estimasi_biaya | decimal | |

---

## 3. Admin — Web Dashboard

Akses via web session (bukan API token). Login di `/admin/login`.

| Method | URL | Fungsi |
|---|---|---|
| GET | `/admin/login` | Halaman login admin |
| POST | `/admin/login` | Proses login |
| POST | `/admin/logout` | Logout admin |
| GET | `/admin/dashboard` | Dashboard: statistik + grafik tren |
| GET | `/admin/pendaftar` | Daftar pendaftar (search, filter, paginate) |
| GET | `/admin/pendaftar/{id}` | Detail pendaftar (5 tab biodata) |
| PATCH | `/admin/pendaftar/{id}/verifikasi` | Ubah status verifikasi |
| GET | `/admin/pendaftar/export` | Export CSV |

---

## Catatan

- 🔒 = Memerlukan header `Authorization: Bearer {token}`
- Semua endpoint biodata mengembalikan 403 jika status sudah `diverifikasi` (FR-10)
- Activity log dicatat otomatis setiap ada perubahan biodata (FR-11)
- `no_pendaftaran` digenerate otomatis format `PMB-YYYY-XXXXX` saat register
