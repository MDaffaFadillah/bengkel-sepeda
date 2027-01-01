# Order Servis Bengkel Sepeda Roda Kota

Aplikasi latihan UAS Laravel untuk mengelola katalog layanan, akun petugas, order servis, rekap bulanan, dan akses API.

## Menyiapkan proyek

Siapkan PHP 8.3+ dengan `pdo_mysql`, `gd`, dan `mbstring`, Composer, serta MySQL/MariaDB. Buat database kosong `uas_bengkel_sepeda`. Dari direktori proyek, jalankan:

```powershell
composer install --no-interaction
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate --no-interaction
php artisan migrate --seed --force --no-interaction
php artisan storage:link --no-interaction
```

Sesuaikan koneksi MySQL pada `.env` sebelum menjalankan migration. Untuk verifikasi pada mesin ini dipakai instance MySQL loopback di port `33317` dengan data di `storage/framework/runtime/mysql`. Arahkan document root web server ke folder `public`. AdminLTE 4.10.1 sudah ada di `public/dist`. Komponen memakai Bootstrap dan Bootstrap Icons dari CDN.

## Akun simulasi

| Akun | Nomor HP |
| --- | --- |
| Admin | `081000000001` |
| Petugas A | `081000000002` |
| Petugas B | `081000000003` |

Tetapkan `BENGKEL_DEMO_PASSWORD` di `.env` lokal sebelum menjalankan seeder akun. Seeder akun demo berjalan pada lingkungan `local` dan `testing`.

## API

Kirim `POST /api/login` dengan `phone`, `password`, dan `perangkat`. Gunakan `Authorization: Bearer <token>` dan `Accept: application/json` untuk `GET /api/user`, `GET /api/order-servis`, `GET /api/order-servis/{id}`, `POST /api/order-servis`, serta `POST /api/logout`. Login berikutnya dari perangkat lain menerbitkan token tersendiri.

## Verifikasi

```powershell
php artisan route:list --no-interaction
php artisan migrate:status --no-interaction
php artisan view:cache --no-interaction
php vendor/phpunit/phpunit/phpunit
```

Konfigurasi default PHPUnit memakai SQLite in-memory (`pdo_sqlite`). Untuk menjalankan tes di MySQL, siapkan database khusus pengujian yang boleh direset, lalu set `DB_CONNECTION`, `DB_DATABASE`, `DB_HOST`, `DB_PORT`, `DB_USERNAME`, dan `DB_PASSWORD` di lingkungan shell yang menjalankan tes. Feature Test menjalankan migration pada database tersebut.

Lock proyek mempertahankan Html2Pdf 5.4.0 sesuai simulasi. TCPDF 6.x bawaannya masih tercatat pada advisory Composer. View PDF aplikasi hanya merender tabel lokal dengan nilai yang di-escape oleh Blade. [Advisory TCPDF](https://github.com/tecnickcom/TCPDF/security/advisories/GHSA-w76r-cf73-c2vx)

Spesifikasi dan kriteria lulus tersedia di [soal simulasi](../SOAL_SIMULASI_UAS_LARAVEL.md). Salinan file domain Lapangin yang sudah ada di folder starter disimpan di direktori lokal `.starter-lapangin` yang diabaikan Git.
