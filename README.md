# Simpanan Koperasi

Aplikasi web simpanan koperasi untuk proyek UAS Pemrograman Web. Aplikasi ini dibangun dengan Laravel dan memakai MySQL. Panduan ini membantu anggota kelompok menyiapkan salinan lokal setelah clone repository.

## Teknologi dan kebutuhan

- PHP 8.3 atau lebih baru, sesuai batas di `composer.json`.
- Composer.
- MySQL atau MariaDB yang berjalan secara lokal.
- Node.js dan npm untuk menjalankan Vite dan aset frontend.
- Git dan akses ke repository GitHub kelompok.

Versi paket PHP yang tepat dipasang dari `composer.lock` saat menjalankan `composer install`.

## Clone repository

Buka Command Prompt / cmd, ketik cd ../.. untuk mundur ke C lalu cd laragon/www untuk masuk ke folder dari laragon.
masukkan perintah dibawah ini untuk clone repositori

```powershell
git clone https://github.com/zuhadnabil/Simpanan-Koperasi.git
```

## Pasang dependensi dan siapkan konfigurasi

Jalankan dari folder proyek:

```powershell
composer install
Copy-Item .env.example .env
```

Buka `.env` dan sesuaikan konfigurasi database dengan MySQL lokal Anda. Contoh nilai untuk menjalankan Laravel pada `127.0.0.1:8000`:

```dotenv
APP_NAME=Laravel
APP_ENV=local
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simpanan_koperasi
DB_USERNAME=root
DB_PASSWORD=
```

Buat database kosong melalui Laragon:

1. Klik **Database** di Laragon untuk membuka HeidiSQL.
2. Di sidebar kiri HeidiSQL, klik kanan pada daftar/tree database, lalu pilih **Create new → Database**.
3. Masukkan nama `simpanan_koperasi`, lalu klik **OK**.

Buat application key, jalankan migrasi, lalu isi data simulasi:

```Terminal
php artisan key:generate
php artisan migrate --seed
```

Seeder menambahkan akun petugas dan pimpinan, jenis simpanan, anggota, serta transaksi awal. Jalankan `migrate --seed` pertama kali pada database kosong. Seeder memakai email dan kode data tetap, jadi jangan jalankan berulang kali pada database yang sama.

## Jalankan aplikasi

1. Buka Laragon, lalu klik **Start All** untuk menyalakan layanan lokal, termasuk MySQL.
2. Di Laragon, klik **Terminal**. Masuk ke folder proyek dan jalankan server Laravel:

```powershell
cd simpanan-koperasi
php artisan serve --host=127.0.0.1 --port=8000
```

Biarkan terminal Laragon ini tetap berjalan.

3. Buka folder proyek `simpanan-koperasi` di Visual Studio Code. Buka **Terminal → New Terminal**, lalu jalankan Vite:

```powershell
npm run dev
```

Biarkan terminal VS Code ini tetap berjalan juga. Jika belum memasang dependensi frontend, jalankan `npm install` sekali dari terminal VS Code sebelum `npm run dev`.

Buka aplikasi di `http://127.0.0.1:8000`. Samakan nilai `APP_URL` di `.env` dengan alamat yang digunakan.

## Akun uji lokal

Setelah seeder berhasil dijalankan, akun simulasi yang tersedia:

| Peran | Email | Kata sandi |
|---|---|---|
| Petugas | `petugas@koperasi.test` | `password` |
| Pimpinan | `pimpinan@koperasi.test` | `password` |

Akun ini hanya untuk pengembangan dan demonstrasi lokal. Jangan memakai kata sandi tersebut untuk lingkungan publik atau produksi.

Verifikasi email dinonaktifkan untuk pengembangan UAS, jadi pendaftaran lokal tidak memerlukan server email. Email tetap harus berformat valid dan belum digunakan oleh akun lain.

## Struktur folder utama

- `app/Models/`: model `Anggota`, `JenisSimpanan`, `TransaksiSimpanan`, dan `User`.
- `app/Http/Controllers/`: controller Laravel.
- `app/Http/Middleware/`: middleware, termasuk pemeriksaan role.
- `routes/web.php`: route halaman web.
- `routes/api.php`: route API.
- `resources/views/`: halaman Blade.
- `resources/js/` dan `resources/css/`: aset frontend.
- `database/migrations/`: struktur tabel.
- `database/seeders/`: akun dan data simulasi.
- `tests/`: pengujian aplikasi.

## Kerja bersama melalui GitHub

- Jangan commit file `.env`, token API, kata sandi, atau data pribadi. File `.env` sudah dikecualikan oleh `.gitignore`; gunakan `.env.example` sebagai contoh konfigurasi.
- Buat branch untuk pekerjaan fitur, lalu commit memakai akun GitHub masing-masing agar kontribusi anggota tercatat.
- Sebelum mulai bekerja, ambil perubahan terbaru dari branch utama:

  ```Terminal
  git pull origin main
  ```

- Cantumkan fitur dan tautan commit setiap anggota pada tabel kontribusi laporan UAS.

## Reset database pengembangan

Jika ingin menghapus seluruh tabel dan membuat ulang data simulasi pada database lokal, jalankan:

```Terminal
php artisan migrate:fresh --seed
```

Perintah tersebut menghapus semua tabel dan data pada database yang sedang dikonfigurasi. Gunakan hanya pada database lokal yang boleh di-reset.
