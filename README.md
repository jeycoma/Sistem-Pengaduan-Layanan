# Sistem Pengaduan Layanan Mahasiswa

Aplikasi pengaduan layanan kampus berbasis PHP Native dan MySQL untuk tugas Pemrograman Web Dasar.

## Fitur

- Registrasi, login, logout, dan proteksi halaman menggunakan session.
- Pengajuan pengaduan mahasiswa dengan upload bukti JPG/PNG.
- CRUD pengaduan untuk mahasiswa dan CRUD kategori untuk admin.
- Relasi tabel pengguna, kategori, pengaduan, dan tanggapan.
- Pencarian judul/deskripsi serta filter status dan kategori.
- Update status Pending, Diproses, dan Selesai oleh admin.
- Prepared Statements, password_hash/password_verify, CSRF token, dan htmlspecialchars.
- Tampilan responsif dengan CSS Grid dan Flexbox tanpa framework CSS.

## Instalasi di XAMPP atau Laragon

1. Salin folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Jalankan Apache dan MySQL.
3. Buat/import database melalui phpMyAdmin dengan membuka `database.sql`.
4. Jika diperlukan, sesuaikan konfigurasi pada `config/koneksi.php`.
5. Buka `http://localhost/Sistem%20Pengaduan%20Layanan/` atau folder sesuai nama instalasi.

## Akun Demo

- Username: `admin`
- Password: `password`
- Peran: Administrator

Mahasiswa dapat dibuat melalui menu Daftar pada halaman registrasi.

## Logo Kampus

Taruh logo kampus pada folder `assets/images/` dengan salah satu nama berikut:

- `logo-kampus.png`
- `logo-kampus.jpg`
- `logo-kampus.jpeg`
- `logo-kampus.webp`

Gunakan ukuran persegi atau mendekati persegi agar tampil rapi. Aplikasi akan menampilkan logo secara otomatis pada header, dan teks tetap tampil jika logo belum tersedia.

## Reset Cepat Akun Admin

Buka `http://localhost/Sistem%20Pengaduan%20Layanan/setup_admin.php`, lalu tekan tombol **Reset Sekarang**. Utilitas ini membuat atau memperbarui akun admin dengan username `admin` dan password `password`. Setelah berhasil dipakai, hapus file `setup_admin.php` untuk keamanan.

## Jika Akun Admin Ditolak

Import ulang `database.sql`. Perintah `INSERT ... ON DUPLICATE KEY UPDATE` akan memperbarui password admin lama menjadi password demo `password`.

Jika tetap ditolak, jalankan query berikut di phpMyAdmin lalu login kembali:

```sql
USE pengaduan_layanan;

INSERT INTO users (nama, username, password, role)
VALUES (
    'Administrator',
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi',
    'admin'
)
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    password = VALUES(password),
    role = 'admin';
```
