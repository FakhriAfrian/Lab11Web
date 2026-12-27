# Lab10Web - PHP OOP, Framework Modular, dan Autentikasi

**Nama:** Fakhri Afrian | **NIM:** 312410074 | **Program Studi:** Teknik Informatika
**Kampus:** Universitas Pelita Bangsa | **Mata Kuliah:** Pemrograman Web (Praktikum 10 dan 11)

## Deskripsi
Aplikasi Toko Buku Kampus: CRUD buku, artikel, dan kategori dengan class `Form` dan `Database`,
front controller, routing whitelist, dan template. Praktikum 11 menambahkan registrasi, login,
logout, session, dashboard, profil, dan hak akses role.

## Kebutuhan
PHP 8.1+ (mysqli, mbstring), Apache dengan mod_rewrite, MySQL/MariaDB, browser.

## Menjalankan Aplikasi
1. Salin project ke `htdocs/lab10_php_oop`, jalankan Apache dan MySQL.
2. Database:
   - Instalasi baru: impor `database/latihan_oop.sql`.
   - Sudah ada data Praktikum 10: jalankan `database/migration_p11.sql` satu kali.
3. Sesuaikan `config.php` (bawaan: `localhost`, `root`, password kosong, `latihan_oop`).
4. Buka http://localhost/lab10_php_oop/ lalu pilih Registrasi.

Jika nama folder berbeda, ubah `RewriteBase` di `.htaccess`.

## Skema Tabel users
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT | primary key, auto increment |
| nama | VARCHAR(100) | wajib |
| email | VARCHAR(120) | unik |
| password_hash | VARCHAR(255) | hasil password_hash() |
| role | VARCHAR(20) | default `user` |

## Akun Uji
| Email | Role | Password |
|---|---|---|
| admin@example.com | admin | dibuat sendiri saat registrasi |
| user@example.com | user | dibuat sendiri saat registrasi |

Daftarkan kedua akun, lalu jadikan salah satunya admin melalui phpMyAdmin:

    UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';

Setelah mengubah role, logout lalu login kembali.

## Struktur Folder
    lab10_php_oop/
    ├── .htaccess, config.php, index.php, README.md
    ├── class/     Auth.php, Database.php, Form.php
    ├── helpers/   functions.php
    ├── module/    admin/ artikel/ auth/ buku/ dashboard/ home/ kategori/ profil/
    ├── template/  header.php, sidebar.php, footer.php
    ├── assets/    css/ img/
    ├── database/  latihan_oop.sql, migration_p11.sql
    └── latihan/   latihan Praktikum 10

## Daftar Route
| Route | Fungsi | Akses |
|---|---|---|
| /home/index, /home/profil | Beranda, tentang pembuat | Publik |
| /auth/register, /auth/login | Registrasi, login | Publik |
| /auth/logout (POST) | Logout | Pengguna login |
| /buku/index, /artikel/index, /kategori/index | Daftar data | Publik |
| /dashboard/index, /profil/index | Dashboard, profil | Login |
| /{buku,artikel,kategori}/{tambah,ubah,hapus} | Kelola data | Login |
| /admin/kelola | Kelola pengguna | Role admin |

Route lain menghasilkan 404.

## Pengujian
Registrasi (data kosong, password pendek, email ganda, data valid), login salah dan benar,
akses `/dashboard/index` tanpa login, logout, dan akses `/admin/kelola` sebagai `user` (403).

> `latihan/` hanya untuk praktikum lokal. `latihan/users.php` dihapus karena memungkinkan
> mengubah tabel users tanpa login; fungsinya digantikan `/admin/kelola`.
