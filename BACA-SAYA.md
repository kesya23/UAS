# UINSU Lost & Found

## Kebutuhan
PHP 8.3+, Composer, MySQL/MariaDB (XAMPP). Cek dengan `php -v`.
Aktifkan di php.ini: pdo_mysql, mbstring, fileinfo, openssl, zip.

## Instalasi
1. Jalankan MySQL di XAMPP, lalu di phpMyAdmin buat database `db_uinsu_lost_found`.
2. `composer create-project laravel/laravel:^13.0 uinsu-lost-found`
3. Salin seluruh isi ZIP ini ke folder project dan timpa file yang sama.
4. Ubah `.env`:

        APP_TIMEZONE=Asia/Jakarta
        DB_CONNECTION=mysql
        DB_HOST=127.0.0.1
        DB_PORT=3306
        DB_DATABASE=db_uinsu_lost_found
        DB_USERNAME=root
        DB_PASSWORD=

5. Di `config/app.php`, pastikan: `'timezone' => env('APP_TIMEZONE', 'UTC'),`
6. `php artisan migrate:fresh --seed`  (menghapus semua tabel di database tersebut)
7. `php artisan storage:link`
8. `php artisan serve`, buka http://127.0.0.1:8000

## Akun demo
| Role | Username | Password |
|---|---|---|
| Admin | admin | admin12345 |
| Petugas | petugas | petugas12345 |
| Mahasiswa | 0401234567 | 0401234567 |
| Mahasiswa | 0701232001 | 0701232001 |
| Mahasiswa | 0501232002 | 0501232002 |

## Daftar uji
- [ ] Login tiap role, logout, password salah.
- [ ] Mahasiswa membuka /admin/dashboard dan /data/mahasiswa: harus 403.
- [ ] CRUD mahasiswa, petugas, kategori, lokasi, kehilangan, temuan.
- [ ] Hapus kategori yang dipakai: harus ditolak.
- [ ] Mahasiswa A lapor temuan, petugas jadikan "tersedia", mahasiswa B klaim.
- [ ] Petugas setujui klaim, catat serah terima, status "dikembalikan".
- [ ] Setelah diverifikasi, mahasiswa tidak bisa edit/hapus laporannya.
- [ ] Pencarian, pagination, rekap, ganti password, tampilan ponsel.

## Catatan
- Kolom `username` ditambahkan pada `users` untuk login petugas/admin (mahasiswa: sama dengan NIM).
- Bootstrap dimuat dari CDN sehingga perlu internet.
