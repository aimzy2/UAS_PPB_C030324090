# Product Requirement Document (PRD)
## Sistem Informasi Pendaftaran dan Seleksi Calon Mahasiswa Baru (PMB)
### Dashboard Web untuk Admin & Aplikasi Mobile untuk Calon Mahasiswa

| Atribut | Keterangan |
|---|---|
| Versi Dokumen | 1.0 |
| Status | Draft untuk Review |
| Tanggal | 8 Juli 2026 |
| Pemilik Produk | Tim Akademik / Panitia PMB |

---

## 1. Ringkasan Eksekutif

Sistem Informasi PMB adalah platform digital dengan pembagian akses berbasis platform: **Aplikasi Mobile (Flutter)** digunakan oleh calon mahasiswa untuk mengisi data pribadi, alamat, orang tua, sekolah asal, dan rencana biaya hidup; sementara **Dashboard Web (Laravel)** digunakan oleh panitia/admin akademik untuk memverifikasi dan mengelola seluruh data pendaftar secara real-time. Kedua platform terhubung ke satu backend REST API yang sama.

---

## 2. Latar Belakang & Tujuan

### 2.1 Latar Belakang
Proses pengumpulan berkas dan pengisian biodata calon mahasiswa secara manual memakan waktu lama dan rentan terhadap kesalahan input data (human error), duplikasi data, serta kesulitan rekapitulasi bagi panitia. Diperlukan sebuah sistem digital terintegrasi, dengan calon mahasiswa mengisi data melalui **Aplikasi Mobile (Flutter)** dan panitia mengelola/memverifikasi data melalui **Dashboard Web (Laravel)**, untuk mempercepat dan mengakuratkan proses ini.

### 2.2 Tujuan
- Menyediakan platform digital terpusat bagi calon mahasiswa untuk melengkapi data profil, alamat, orang tua, sekolah, dan biaya hidup.
- Memudahkan panitia/admin akademik dalam memverifikasi dan mengelola data pendaftar secara real-time.
- Mengurangi kesalahan input data melalui validasi otomatis pada form.
- Mempercepat proses rekapitulasi dan pelaporan jumlah pendaftar.

### 2.3 Metrik Keberhasilan (Success Metrics)
| Metrik | Target |
|---|---|
| Waktu rata-rata pengisian formulir lengkap | < 15 menit |
| Tingkat penyelesaian pendaftaran (completion rate) | > 85% |
| Waktu verifikasi data per pendaftar oleh admin | < 5 menit |
| Error rate input data (field wajib kosong/invalid) | < 2% |
| Uptime sistem selama periode PMB | ≥ 99% |

---

## 3. Ruang Lingkup (Scope)

### 3.1 Termasuk dalam Lingkup
- Registrasi & login akun calon mahasiswa (Aplikasi Mobile).
- Form biodata multi-tab (Profile, Alamat, Orang Tua, Sekolah, Biaya Hidup) — diakses via Mobile.
- Auto-save / simpan per tab dengan indikator progres kelengkapan data.
- Login admin dan Dashboard Web dengan statistik pendaftar dan manajemen data (CRUD) — diakses via Web.
- Modul verifikasi status pendaftaran oleh admin (Web).
- REST API dengan autentikasi token yang menghubungkan Mobile (mahasiswa) dan Web (admin) ke satu backend yang sama.

### 3.2 Di Luar Lingkup (Out of Scope) — Fase 1
- Pembayaran biaya pendaftaran/registrasi online (payment gateway).
- Ujian seleksi/tes online terintegrasi.
- Upload dan OCR berkas dokumen (ijazah, KTP, KK) — dapat menjadi fase berikutnya.
- Notifikasi WhatsApp/SMS otomatis (hanya email/in-app notification pada fase 1).
- Multi-bahasa (Indonesia saja pada fase 1).

---

## 4. Aktor & Hak Akses (User Roles)

| Aktor | Platform | Deskripsi |
|---|---|---|
| **Calon Mahasiswa (Pendaftar)** | Aplikasi Mobile (Flutter) | Registrasi akun, login, mengisi/mengubah/menyimpan biodata melalui form multi-tab, melihat status verifikasi pendaftaran, melihat riwayat perubahan data. |
| **Admin Akademik (Panitia)** | Dashboard Web (Laravel) | Login sebagai admin, mengakses dashboard statistik, mengelola data master pendaftar (CRUD), memverifikasi data, memperbarui status pendaftaran, mengekspor data (CSV/Excel). |

---

## 5. User Stories

### Calon Mahasiswa
1. Sebagai calon mahasiswa, saya ingin mendaftar akun agar mendapat Nomor Pendaftaran otomatis untuk melacak status saya.
2. Sebagai calon mahasiswa, saya ingin login dengan aman menggunakan token agar sesi saya terlindungi saat menggunakan Aplikasi Mobile.
3. Sebagai calon mahasiswa, saya ingin mengisi data secara bertahap per tab dan menyimpannya sebagian, agar saya tidak kehilangan data jika koneksi terputus.
4. Sebagai calon mahasiswa, saya ingin melihat indikator kelengkapan data (misal: 3 dari 5 tab selesai) agar saya tahu apa yang masih perlu dilengkapi.
5. Sebagai calon mahasiswa, saya ingin melihat status verifikasi pendaftaran saya (Menunggu / Diverifikasi / Ditolak beserta alasan) secara real-time.

### Admin Akademik
6. Sebagai admin, saya ingin melihat dashboard ringkasan jumlah pendaftar agar dapat memantau progres PMB.
7. Sebagai admin, saya ingin mencari dan memfilter data pendaftar (berdasarkan status, asal sekolah, tanggal daftar) agar mudah menemukan data tertentu.
8. Sebagai admin, saya ingin memverifikasi atau menolak data pendaftar beserta catatan alasan, agar pendaftar mengetahui tindak lanjut yang diperlukan.
9. Sebagai admin, saya ingin mengekspor data pendaftar ke Excel/CSV untuk keperluan pelaporan ke pimpinan.

---

## 6. Kebutuhan Fungsional (Functional Requirements)

### 6.1 Modul Autentikasi
| ID | Kebutuhan |
|---|---|
| FR-01 | Sistem menyediakan registrasi akun baru dengan validasi email unik dan password minimal 8 karakter (kombinasi huruf & angka). |
| FR-02 | Sistem menghasilkan Nomor Pendaftaran otomatis dan unik (format: `PMB-YYYY-XXXXX`) saat registrasi berhasil. |
| FR-03 | Sistem menyediakan login berbasis token (Laravel Sanctum): Dashboard Web untuk role admin, Aplikasi Mobile untuk role mahasiswa. |
| FR-04 | Sistem menyediakan fitur lupa password melalui email reset link/OTP. |
| FR-05 | Token yang tidak digunakan akan kedaluwarsa otomatis setelah periode tertentu (misal 24 jam) dan mendukung refresh/re-login. |
| FR-06 | Sistem membatasi percobaan login yang gagal (rate limiting) untuk mencegah brute force. |

### 6.2 Modul Formulir Biodata Terintegrasi (Multi-Tab Form) — Aplikasi Mobile

**Tab 1 — Profile**
NISN, Nama Lengkap, NIK, NPWP (opsional), Tempat Lahir, Tanggal Lahir, Agama, Jenis Kelamin, Golongan Darah, No. Handphone, Email.
- Validasi: NIK 16 digit numerik, NISN 10 digit numerik, No. HP format Indonesia, Email format valid.

**Tab 2 — Alamat**
Alamat Lengkap, RT/RW, Kecamatan, Kabupaten/Kota, Provinsi, Kode Pos.
- Dropdown Provinsi/Kabupaten/Kecamatan menggunakan data wilayah administratif standar (misal API Kemendagri/wilayah.id) agar konsisten dan mengurangi human error.

**Tab 3 — Orang Tua / Wali**
Nama Ayah, Nama Ibu, Pekerjaan Ayah, Pekerjaan Ibu, Penghasilan Orang Tua (rentang atau nominal), Nomor HP Orang Tua/Wali (untuk kontak darurat).

**Tab 4 — Sekolah Asal**
Nama Instansi Sekolah (SMA/SMK/MA), Jurusan/Peminatan, Tahun Kelulusan, Nilai Rata-rata Rapor/Ijazah.

**Tab 5 — Biaya Hidup**
Rencana Tempat Tinggal Selama Kuliah (Kos, Kontrak, Rumah Orang Tua, Asrama), Estimasi Biaya Hidup per Bulan.

**Ketentuan Umum Form:**
| ID | Kebutuhan |
|---|---|
| FR-07 | Setiap tab dapat disimpan secara independen (partial save), tidak harus mengisi seluruh tab sekaligus. |
| FR-08 | Sistem menampilkan progress bar/indikator kelengkapan data (persentase per tab dan total). |
| FR-09 | Sistem melakukan validasi input secara real-time (client-side) dan server-side. |
| FR-10 | Data yang sudah diverifikasi admin tidak dapat diubah oleh pendaftar tanpa persetujuan ulang admin (data lock setelah verifikasi). |
| FR-11 | Sistem menyimpan riwayat perubahan data (audit trail) untuk keperluan tracking. |

### 6.3 Modul Dashboard & Manajemen Admin — Dashboard Web
| ID | Kebutuhan |
|---|---|
| FR-12 | Dashboard menampilkan ringkasan statistik: total pendaftar, jumlah menunggu verifikasi, terverifikasi, ditolak, serta grafik tren pendaftaran harian. |
| FR-13 | Tabel data master pendaftar dengan fitur pencarian (nama/no. pendaftaran/NIK), filter (status, asal sekolah, tanggal), dan sorting. |
| FR-14 | Admin dapat melihat detail lengkap seluruh tab data seorang pendaftar dalam satu halaman. |
| FR-15 | Admin dapat mengubah status pendaftaran (Menunggu / Diverifikasi / Ditolak) disertai catatan/alasan. |
| FR-16 | Admin dapat mengekspor data pendaftar ke format Excel/CSV. |
| FR-17 | Sistem mencatat log aktivitas admin (siapa memverifikasi, kapan, perubahan apa) untuk akuntabilitas. |

---

## 7. Kebutuhan Non-Fungsional

| Kategori | Kebutuhan |
|---|---|
| **Keamanan** | Password di-hash (bcrypt/argon2), komunikasi API menggunakan HTTPS, token berbasis Laravel Sanctum, proteksi terhadap SQL Injection & XSS, validasi input di sisi server. |
| **Performa** | Waktu respons API < 1 detik untuk operasi CRUD standar; dashboard admin sanggup menangani hingga ribuan data pendaftar tanpa penurunan performa signifikan. |
| **Skalabilitas** | Arsitektur API-first agar mudah diintegrasikan dengan sistem lain (SIAKAD) di masa depan. |
| **Ketersediaan** | Target uptime ≥ 99% selama periode pendaftaran berlangsung. |
| **Usability** | Aplikasi Mobile: form multi-tab intuitif dengan indikator progres yang jelas, dioptimalkan untuk layar kecil. Dashboard Web: antarmuka admin yang responsif untuk tablet/desktop, tabel dan grafik mudah dibaca. |
| **Kompatibilitas** | Aplikasi Mobile (mahasiswa) mendukung Android & iOS (via Flutter); Dashboard Web (admin) mendukung browser modern (Chrome, Firefox, Edge, Safari). |
| **Backup & Recovery** | Backup database otomatis harian selama periode PMB berlangsung. |

---

## 8. Perancangan Struktur Database (Entitas)

Struktur database dirancang secara ternormalisasi dengan relasi **One-to-One** antara `users` dan tabel data pendaftar, memudahkan pemisahan concern per modul form.

### 8.1 Tabel `users`
| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | Auto increment |
| email | varchar, unique | |
| password | varchar | Hashed |
| role | enum('admin','mahasiswa') | |
| email_verified_at | timestamp, nullable | |
| created_at, updated_at | timestamp | |

### 8.2 Tabel `pendaftar_profile`
| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id | Unique (One-to-One) |
| no_pendaftaran | varchar, unique | Auto-generated |
| nisn | varchar(10) | |
| nama | varchar | |
| nik | varchar(16) | |
| npwp | varchar, nullable | |
| tempat_lahir | varchar | |
| tanggal_lahir | date | |
| agama | varchar | |
| jenis_kelamin | enum('L','P') | |
| golongan_darah | varchar, nullable | |
| no_hp | varchar | |
| status_verifikasi | enum('menunggu','diverifikasi','ditolak') | default 'menunggu' |
| catatan_verifikasi | text, nullable | Diisi admin saat menolak |
| created_at, updated_at | timestamp | |

> Catatan: `email` sebaiknya tetap mengacu ke tabel `users` (tidak diduplikasi) untuk menjaga single source of truth.

### 8.3 Tabel `pendaftar_alamat`
| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id, unique | |
| alamat_lengkap | text | |
| rt_rw | varchar | |
| kecamatan | varchar | |
| kabupaten_kota | varchar | |
| provinsi | varchar | |
| kode_pos | varchar(5) | |
| created_at, updated_at | timestamp | |

### 8.4 Tabel `pendaftar_ortu`
| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id, unique | |
| nama_ayah | varchar | |
| nama_ibu | varchar | |
| pekerjaan_ayah | varchar | |
| pekerjaan_ibu | varchar | |
| penghasilan | decimal(15,2) | |
| no_hp_wali | varchar, nullable | |
| created_at, updated_at | timestamp | |

### 8.5 Tabel `pendaftar_sekolah`
| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id, unique | |
| asal_sekolah | varchar | |
| jurusan | varchar | |
| tahun_lulus | year | |
| nilai_rata_rata | decimal(5,2) | |
| created_at, updated_at | timestamp | |

### 8.6 Tabel `pendaftar_biaya`
| Field | Tipe | Keterangan |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id, unique | |
| rencana_tinggal | enum('kos','kontrak','rumah_ortu','asrama') | |
| estimasi_biaya | decimal(12,2) | |
| created_at, updated_at | timestamp | |

### 8.7 Tabel Tambahan (Disarankan)
| Tabel | Field Utama | Keterangan |
|---|---|---|
| `activity_logs` | id, user_id, action, description, created_at | Mencatat aktivitas verifikasi/perubahan data oleh admin (audit trail). |
| `personal_access_tokens` | (default Sanctum) | Dikelola otomatis oleh Laravel Sanctum untuk token API. |

**Diagram Relasi (ringkas):**
```
users (1) ──── (1) pendaftar_profile
users (1) ──── (1) pendaftar_alamat
users (1) ──── (1) pendaftar_ortu
users (1) ──── (1) pendaftar_sekolah
users (1) ──── (1) pendaftar_biaya
users (1) ──── (N) activity_logs
```

---

## 9. Rancangan API (Ringkasan Endpoint)

| Method | Endpoint | Deskripsi | Akses |
|---|---|---|---|
| POST | `/api/register` | Registrasi akun baru | Publik |
| POST | `/api/login` | Login & dapatkan token | Publik |
| POST | `/api/logout` | Logout (revoke token) | Autentikasi |
| GET | `/api/me` | Data akun & status kelengkapan form | Mahasiswa |
| GET/PUT | `/api/biodata/profile` | Ambil/simpan Tab Profile | Mahasiswa |
| GET/PUT | `/api/biodata/alamat` | Ambil/simpan Tab Alamat | Mahasiswa |
| GET/PUT | `/api/biodata/ortu` | Ambil/simpan Tab Orang Tua | Mahasiswa |
| GET/PUT | `/api/biodata/sekolah` | Ambil/simpan Tab Sekolah | Mahasiswa |
| GET/PUT | `/api/biodata/biaya` | Ambil/simpan Tab Biaya Hidup | Mahasiswa |
| GET | `/api/admin/dashboard` | Statistik ringkasan pendaftar | Admin |
| GET | `/api/admin/pendaftar` | List/filter/search data pendaftar | Admin |
| GET | `/api/admin/pendaftar/{id}` | Detail lengkap satu pendaftar | Admin |
| PATCH | `/api/admin/pendaftar/{id}/verifikasi` | Ubah status verifikasi | Admin |
| GET | `/api/admin/pendaftar/export` | Export data ke Excel/CSV | Admin |

Semua endpoint (kecuali register/login) menggunakan header `Authorization: Bearer {token}` sesuai skema Laravel Sanctum.

---

## 10. Spesifikasi Teknologi (Tech Stack)

| Layer | Teknologi |
|---|---|
| Backend API | Laravel 13, MySQL |
| Dashboard Web (Admin) | Blade Template, Tailwind CSS |
| API Authentication | Laravel Sanctum (Bearer Token) |
| Aplikasi Mobile (Mahasiswa) | Flutter, HTTP Client Dio |
| State Management (Mobile) | Riverpod / Provider / BLoC (pilih salah satu secara konsisten) |
| Version Control | Git (disarankan branching model: Git Flow) |

---

## 11. Alur Pengguna Utama (User Flow)

**Alur Calon Mahasiswa (Aplikasi Mobile):**
1. Registrasi akun → menerima Nomor Pendaftaran.
2. Login → diarahkan ke halaman form multi-tab.
3. Mengisi & menyimpan data per tab (dapat dilakukan bertahap, tidak berurutan).
4. Melihat indikator kelengkapan data.
5. Menunggu verifikasi admin → menerima notifikasi status (diverifikasi/ditolak beserta catatan).
6. Jika ditolak, dapat memperbaiki data pada tab terkait dan mengirim ulang.

**Alur Admin (Dashboard Web):**
1. Login sebagai admin → masuk ke dashboard statistik.
2. Melihat daftar pendaftar → mencari/memfilter data tertentu.
3. Membuka detail pendaftar → meninjau seluruh data 5 tab.
4. Memverifikasi atau menolak (dengan catatan) → status ter-update real-time ke pendaftar.
5. Mengekspor data untuk pelaporan.

---

## 12. Asumsi & Batasan

- Data wilayah administratif (provinsi/kabupaten/kecamatan) menggunakan sumber data standar yang telah tersedia.
- Setiap pendaftar hanya memiliki satu akun aktif per periode PMB.
- Sistem hanya menangani data biodata; proses pembayaran dan ujian seleksi berada di luar cakupan fase 1.
- Kapasitas pendaftar diasumsikan pada skala ratusan hingga ribuan per periode (perlu dikonfirmasi ke stakeholder untuk kebutuhan load testing).

## 13. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Lonjakan trafik saat mendekati batas akhir pendaftaran | Load testing sebelum periode PMB, penerapan caching & queue untuk proses berat (export data). |
| Data tidak lengkap/pendaftar tidak menyelesaikan form | Reminder otomatis via email, indikator progres yang jelas. |
| Kesalahan input NIK/NISN duplikat | Validasi unique di level database dan aplikasi. |
| Kebocoran data pribadi (NIK, penghasilan ortu) | Enkripsi data sensitif, pembatasan akses admin sesuai role, HTTPS wajib. |

## 14. Roadmap Fase Berikutnya (Future Scope)

- Integrasi payment gateway untuk biaya pendaftaran.
- Upload dokumen pendukung (ijazah, KTP, KK, foto) dengan validasi format/ukuran.
- Modul ujian seleksi online.
- Notifikasi WhatsApp/SMS.
- Integrasi dengan Sistem Informasi Akademik (SIAKAD) untuk migrasi data mahasiswa baru yang diterima.

---

*Dokumen ini bersifat living document dan dapat diperbarui seiring diskusi lebih lanjut dengan stakeholder.*
