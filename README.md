# Aplikasi Presensi Siswa SMAN 1 Mranggen

Aplikasi web presensi siswa berbasis QR Code untuk Admin, Guru, dan Siswa. Dibuat dengan Laravel, Blade, MySQL, QR Code lokal, dan export laporan Excel/PDF tanpa API eksternal.

## Panduan Cepat Folder

Dokumentasi struktur proyek ada di:

- `docs/STRUKTUR_FOLDER.md`
- `resources/views/README.md`

File yang paling sering diedit:

- `routes/web.php` untuk route halaman.
- `app/Http/Controllers/` untuk logic proses.
- `app/Models/` untuk relasi database.
- `resources/views/` untuk tampilan Blade.
- `resources/css/app.css` untuk Tailwind dan komponen tampilan.
- `database/migrations/` untuk struktur tabel.
- `database/seeders/DatabaseSeeder.php` untuk data awal.

## Akun Awal

Semua password awal: `password`

- Admin: `admin@sman1mranggen.sch.id`
- Guru: `guru@sman1mranggen.sch.id`
- Siswa: `siswa@sman1mranggen.sch.id`

## Setup di Laragon

1. Buka Laragon, start Apache/Nginx dan MySQL.
2. Buat database MySQL:
   ```sql
   CREATE DATABASE presensi_sman1_mranggen;
   ```
3. Masuk ke folder proyek:
   ```bash
   cd C:\Users\RYAN AKBAR\Documents\Codex\2026-05-17\buatkan-aplikasi-web-presensi-kehadiran-siswa
   ```
4. Install dependency:
   ```bash
   composer install
   ```
5. Salin file environment jika belum ada:
   ```bash
   copy .env.example .env
   ```
6. Pastikan konfigurasi database di `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=presensi_sman1_mranggen
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Generate key aplikasi:
   ```bash
   php artisan key:generate
   ```
8. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
9. Jalankan server:
   ```bash
   php artisan serve
   ```
10. Buka `http://127.0.0.1:8000`.

## Build Tailwind

Jika mengubah tampilan Blade atau Tailwind, jalankan:

```bash
npm.cmd run build
php artisan view:clear
```

Jangan edit file di `public/build/assets/` karena file tersebut adalah hasil build otomatis.

## Fitur

- Login/logout role Admin, Guru, dan Siswa.
- Dashboard admin berisi statistik, grafik 7 hari, dan siswa belum hadir.
- CRUD master user, guru, siswa, kelas, mata pelajaran, dan jadwal.
- Guru dapat melihat siswa/jadwal, membuka sesi presensi, menampilkan QR, menutup sesi, dan melihat data presensi.
- Siswa dapat melihat jadwal, scan QR, input token manual, melihat riwayat, dan edit profil.
- Validasi sesi aktif, kelas sesuai, dan mencegah presensi ganda.
- Laporan dapat difilter berdasarkan kelas, tanggal, bulan, semester, lalu export Excel dan PDF.
