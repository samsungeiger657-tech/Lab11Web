# Praktikum 11 — Autentikasi dan Manajemen Sesi PHP

Project ini merupakan implementasi mandiri yang mengikuti instruksi Modul Praktikum 11. Modul asli meminta melanjutkan base project Praktikum 10. Karena file project Praktikum 10 tidak disertakan, paket ini menyediakan kerangka Lab10Web yang dapat langsung dijalankan dan sudah menyertakan CRUD artikel sederhana sebagai pengganti integrasi CRUD lama. Jika Anda memiliki project Praktikum 10 sendiri, pertahankan file CRUD dan gabungkan class serta route autentikasi dari paket ini.

## 1. Kebutuhan
- XAMPP/Laragon dengan Apache, PHP 8+, MySQL/MariaDB
- VS Code atau editor lain
- Ekstensi PHP mysqli aktif

## 2. Instalasi
1. Ekstrak folder `Praktikum_11_Autentikasi_Manajemen_Sesi.zip`.
2. Salin folder `Lab10Web` ke `C:\xampp\htdocs\`.
3. Jalankan Apache dan MySQL dari XAMPP.
4. Buka `http://localhost/phpmyadmin`.
5. Pilih tab **Import**, pilih file `database.sql`, lalu klik **Import/Go**.
6. Periksa `config.php`. Default XAMPP: host `localhost`, user `root`, password kosong, database `lab10web`.
7. Pastikan `.htaccess` ikut tersalin dan `mod_rewrite` Apache aktif.
8. Buka `http://localhost/Lab10Web/artikel/index`.

## 3. Registrasi dan login
- Buka `http://localhost/Lab10Web/auth/register`.
- Isi nama, email, password minimal 8 karakter, dan konfirmasi.
- Login melalui `http://localhost/Lab10Web/auth/login`.
- Setelah login, dashboard akan tampil.
- Logout melalui menu Logout.

## 4. Membuat akun admin
Registrasi publik selalu membuat role `user`. Untuk pengujian admin, setelah mendaftar buka phpMyAdmin > database `lab10web` > tab SQL, jalankan:
```sql
UPDATE users SET role = 'admin' WHERE email = 'email-akun-anda@example.com';
```
Ganti email contoh dengan email akun yang sudah didaftarkan. Logout lalu login kembali agar nilai role pada session diperbarui. Route admin: `/admin/kelola`.

## 5. Daftar route
| Route | Keterangan | Akses |
|---|---|---|
| `/artikel/index` | Daftar artikel | Publik |
| `/artikel/tambah` | Tambah artikel | Login |
| `/artikel/ubah?id=1` | Ubah artikel | Login |
| `/artikel/hapus` | Hapus artikel (POST) | Login |
| `/auth/register` | Registrasi | Publik |
| `/auth/login` | Login | Publik |
| `/auth/logout` | Logout | Login aktif |
| `/dashboard/index` | Dashboard | Login |
| `/profil/index` | Profil dari session | Login |
| `/admin/kelola` | Halaman admin | Role admin |

## 6. Skema database
Tabel `users`: `id`, `nama`, `email` (UNIQUE), `password_hash`, `role`, `created_at`.
Tabel `artikel`: `id`, `judul`, `isi`, `created_by`, `created_at`, `updated_at`.

## 7. Pengujian sesuai modul
1. Buka `/auth/register`: form tampil.
2. Kirim form kosong atau email tidak valid: validasi menolak.
3. Password kurang dari 8 karakter: ditolak.
4. Daftarkan email yang sama: muncul pesan email sudah terdaftar.
5. Registrasi valid: akun tersimpan.
6. Coba login dengan password salah: muncul pesan umum.
7. Login benar: session dibuat dan dashboard terbuka.
8. Logout, lalu buka dashboard: diarahkan ke login.
9. Login, refresh dashboard: status login tetap aktif.
10. Logout: session dan cookie session dihapus.
11. Buka `/route-tidak-ada`: tampil 404.
12. Login sebagai user lalu buka `/admin/kelola`: server menolak dengan 403. Ubah role akun menjadi admin untuk menguji akses berhasil.

## 8. Catatan keamanan
- Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`.
- Query input menggunakan prepared statement.
- Session ID diregenerasi setelah login.
- Route privat diperiksa di server, bukan hanya menyembunyikan menu.
- Data keluaran pengguna di-escape dengan `htmlspecialchars()`.
- Untuk aplikasi produksi, tambahkan token CSRF dan ubah logout menjadi POST.

## 9. Kendala umum
- **404:** cek nama folder, `RewriteBase /Lab10Web/`, `mod_rewrite`, dan konfigurasi Apache.
- **Class not found:** cek nama file dan `require_once`.
- **Koneksi database gagal:** cek MySQL aktif dan konfigurasi `config.php`.
- **Headers already sent:** pastikan `session_start()` berada di awal `index.php`, tidak ada spasi/BOM sebelum `<?php`.
- **Login gagal:** cek apakah kolom `password_hash` benar-benar berisi hasil `password_hash()`, bukan password biasa.

## 10. Screenshot laporan
Ambil screenshot asli dari browser dan phpMyAdmin setelah menjalankan project:
1. Struktur folder project di VS Code.
2. Form registrasi.
3. Data tabel `users` yang memperlihatkan `password_hash` (jangan tampilkan password asli).
4. Form login.
5. Dashboard setelah login.
6. Menu profil.
7. Logout dan akses dashboard tanpa login.
8. Penolakan akses user ke halaman admin (403).
9. Halaman admin saat role admin.
10. Halaman 404.
11. CRUD artikel: daftar, tambah, ubah, hapus.

Screenshot tidak disertakan secara palsu dalam paket ini; ambil dari hasil aplikasi yang benar-benar berjalan di komputer Anda.
