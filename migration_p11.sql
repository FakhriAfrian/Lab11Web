-- Migrasi tabel users dari Praktikum 10 ke Praktikum 11 tanpa menghapus data.
-- Jalankan SATU KALI. Email sudah UNIQUE sejak Praktikum 10.
USE latihan_oop;

ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;
UPDATE users SET password_hash = password WHERE password IS NOT NULL;
-- Akun tanpa password dikunci: '!' bukan hash valid, password_verify() selalu gagal.
UPDATE users SET password_hash = '!' WHERE password_hash IS NULL;
ALTER TABLE users
  MODIFY password_hash VARCHAR(255) NOT NULL,
  ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user',
  DROP COLUMN password;
