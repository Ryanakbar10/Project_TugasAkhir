# Panduan Folder View

Folder `resources/views` berisi semua file tampilan Blade.

## Urutan Membaca

1. `layouts/app.blade.php`
   - Layout utama setelah login.
   - Berisi sidebar, menu role, judul halaman, profil kanan atas, alert, dan tempat konten halaman.

2. `auth/`
   - Halaman login, lupa password, dan reset password.

3. `admin/`
   - Halaman untuk role Admin.
   - CRUD admin memakai template umum di `admin/crud/index.blade.php` dan `admin/crud/form.blade.php`.

4. `guru/`
   - Halaman untuk role Guru.
   - Sesi presensi dan QR ada di `guru/sesi.blade.php` dan `guru/sesi-show.blade.php`.

5. `siswa/`
   - Halaman untuk role Siswa.
   - Scan QR ada di `siswa/scan.blade.php`.

6. `laporan/`
   - Halaman laporan admin.
   - `pdf.blade.php` khusus untuk export PDF, jadi CSS-nya dibuat sederhana dan terpisah.

## Catatan Tailwind

Komponen global seperti `.card`, `.btn`, `.table`, `.input`, `.alert`, dan `.actions` didefinisikan di:

```text
resources/css/app.css
```

File di `public/build/assets/` adalah hasil build Vite dan tidak perlu diedit manual.

