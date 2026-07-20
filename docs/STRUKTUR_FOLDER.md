# Struktur Folder Proyek

Dokumen ini dibuat supaya struktur aplikasi Presensi Online SMAN 1 Mranggen lebih mudah dipahami saat dibuka di VS Code.

## Folder Utama

| Folder/File | Fungsi |
| --- | --- |
| `app/` | Berisi kode utama Laravel seperti controller, model, middleware, dan provider. |
| `app/Http/Controllers/` | Berisi controller untuk menerima request dari route dan mengatur alur data ke view. |
| `app/Http/Controllers/Admin/` | Controller khusus role Admin, seperti dashboard dan CRUD data master. |
| `app/Http/Controllers/Guru/` | Controller khusus role Guru, seperti dashboard, sesi presensi, QR Code, data siswa, dan profil guru. |
| `app/Http/Controllers/Siswa/` | Controller khusus role Siswa, seperti dashboard, jadwal, scan QR, riwayat, dan profil siswa. |
| `app/Http/Middleware/` | Middleware, termasuk pengecekan role pengguna. |
| `app/Models/` | Model Eloquent yang mewakili tabel database. |
| `database/migrations/` | Struktur tabel database MySQL. |
| `database/seeders/` | Data awal aplikasi, termasuk akun admin, guru, dan siswa. |
| `resources/views/` | Tampilan Blade untuk halaman web. |
| `resources/css/app.css` | File Tailwind CSS utama, termasuk komponen UI seperti card, tombol, tabel, input, dan alert. |
| `resources/js/app.js` | File JavaScript utama untuk Vite. |
| `routes/web.php` | Daftar route halaman web. |
| `public/` | File yang bisa diakses browser, seperti `index.php`, gambar, QR scanner lokal, dan hasil build Vite. |
| `docs/` | Dokumen pendukung skripsi, diagram, BAB IV, dan panduan struktur proyek. |
| `scripts/` | Script bantuan untuk membuat diagram/dokumen. |
| `.env` | Konfigurasi lokal, termasuk koneksi database. |
| `composer.json` | Daftar dependency PHP/Laravel. |
| `package.json` | Daftar dependency Node.js, Vite, dan Tailwind. |
| `vite.config.js` | Konfigurasi build frontend dengan Vite dan Tailwind. |

## Struktur Controller

| Controller | Fungsi |
| --- | --- |
| `AuthController.php` | Login, logout, lupa password, dan reset password. |
| `AccountController.php` | Ganti kata sandi pengguna yang sedang login. |
| `Admin/DashboardController.php` | Dashboard admin, statistik, grafik, dan siswa belum hadir. |
| `Admin/UserController.php` | CRUD akun pengguna. |
| `Admin/GuruController.php` | CRUD data guru. |
| `Admin/SiswaController.php` | CRUD data siswa. |
| `Admin/KelasController.php` | CRUD data kelas. |
| `Admin/MataPelajaranController.php` | CRUD mata pelajaran. |
| `Admin/JadwalController.php` | CRUD jadwal pelajaran. |
| `Guru/DashboardController.php` | Dashboard guru. |
| `Guru/PresensiController.php` | Data siswa, jadwal, buka sesi, lihat QR, tutup sesi, hapus sesi, dan data presensi. |
| `Guru/ProfileController.php` | Edit profil guru. |
| `Siswa/DashboardController.php` | Dashboard siswa. |
| `Siswa/PresensiController.php` | Jadwal siswa, scan QR, presensi manual, riwayat, dan profil siswa. |
| `LaporanController.php` | Laporan admin, filter, export Excel, dan export PDF. |

## Struktur Model

| Model | Tabel | Fungsi |
| --- | --- | --- |
| `User` | `users` | Akun login dan role pengguna. |
| `Guru` | `gurus` | Data guru yang terhubung ke akun user. |
| `Siswa` | `siswas` | Data siswa yang terhubung ke akun user dan kelas. |
| `Kelas` | `kelas` | Data kelas. |
| `MataPelajaran` | `mata_pelajarans` | Data mata pelajaran. |
| `Jadwal` | `jadwals` | Jadwal kelas, guru, dan mata pelajaran. |
| `SesiPresensi` | `sesi_presensis` | Sesi presensi yang dibuat guru dan memiliki QR/token. |
| `Presensi` | `presensis` | Catatan kehadiran siswa pada sesi presensi. |

## Struktur View Blade

| Folder View | Fungsi |
| --- | --- |
| `resources/views/layouts/` | Layout utama setelah login, berisi sidebar, topbar, profile card, alert, dan `@yield('content')`. |
| `resources/views/auth/` | Halaman login, lupa password, dan reset password. |
| `resources/views/admin/` | Dashboard admin. |
| `resources/views/admin/crud/` | Template umum untuk halaman daftar dan form CRUD admin. |
| `resources/views/guru/` | Dashboard guru, data siswa, jadwal, sesi presensi, QR sesi, data presensi, dan profil guru. |
| `resources/views/siswa/` | Dashboard siswa, jadwal, scan QR, riwayat, dan profil siswa. |
| `resources/views/laporan/` | Halaman laporan admin dan template PDF. |
| `resources/views/welcome.blade.php` | Halaman awal sederhana yang mengarah ke login. |

## Alur Role

| Role | Route Awal | Folder View | Controller Utama |
| --- | --- | --- | --- |
| Admin | `/admin/dashboard` | `resources/views/admin/` | `app/Http/Controllers/Admin/` |
| Guru | `/guru/dashboard` | `resources/views/guru/` | `app/Http/Controllers/Guru/` |
| Siswa | `/siswa/dashboard` | `resources/views/siswa/` | `app/Http/Controllers/Siswa/` |

## File Frontend Tailwind

| File | Fungsi |
| --- | --- |
| `resources/css/app.css` | Tempat import Tailwind dan komponen global aplikasi. |
| `resources/js/app.js` | Entry JavaScript Vite. |
| `vite.config.js` | Menghubungkan Laravel, Vite, dan Tailwind. |
| `public/build/manifest.json` | Manifest hasil build Vite. |
| `public/build/assets/` | CSS dan JS hasil build. Tidak perlu diedit manual. |

## Catatan Penting

- Edit tampilan utama di `resources/views/layouts/app.blade.php`.
- Edit warna, tombol, card, tabel, input, dan komponen global di `resources/css/app.css`.
- Jangan edit file di `public/build/assets/` karena itu hasil otomatis dari `npm.cmd run build`.
- Setelah mengubah Tailwind atau Blade, jalankan:

```bash
npm.cmd run build
php artisan view:clear
```

- Untuk menjalankan aplikasi:

```bash
php artisan serve
```

