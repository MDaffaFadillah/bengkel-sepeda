# Sistem Informasi Order Servis — Bengkel Sepeda Roda Kota

![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![AdminLTE 4](https://img.shields.io/badge/AdminLTE-4-0D6EFD)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Supabase Storage](https://img.shields.io/badge/Supabase-Storage-3FCF8E?logo=supabase&logoColor=white)
![Laravel Sanctum](https://img.shields.io/badge/Laravel-Sanctum-FF2D20?logo=laravel&logoColor=white)

Bengkel Sepeda Roda Kota menggantikan bon servis kertas dengan catatan digital. Petugas bisa mencatat pekerjaan dan biayanya, memantau status order, serta menyimpan foto kondisi sepeda. Riwayat servis bisa dibuka kembali, dirangkum dalam laporan bulanan berformat PDF, atau diakses lewat API untuk integrasi dengan aplikasi lain.

> [!TIP]
> **Akses Live Demo**
>
> Buka [bengkel-sepeda-omega.vercel.app](https://bengkel-sepeda-omega.vercel.app) dan masuk dengan salah satu akun uji di bawah.

## Akun uji dan hak akses

Masukkan **Nomor HP** dan sandi pada halaman login.

| Peran | Nomor HP | Sandi demo | Hak akses |
| --- | --- | --- | --- |
| Admin | `081000000001` | `Simulasi-Servis-123!` | Kelola kategori, layanan, dan akun pengguna. Lihat dan buat order, kelola semua order Draf, serta lihat dan cetak rekap bulanan. |
| Petugas | `081000000002` | `Simulasi-Servis-123!` | Lihat katalog dan order, buat order, unggah atau ganti foto pada Draf milik sendiri, finalkan order sendiri, serta lihat dan cetak rekap bulanan. |
| Petugas tambahan (seeder lokal) | `081000000003` | `Simulasi-Servis-123!` | Hak akses sama dengan akun Petugas. |

Di komputer lokal, seeder membuat akun tersebut dengan sandi yang Anda atur lewat `BENGKEL_DEMO_PASSWORD` pada lingkungan `local` atau `testing`.

## Fitur utama

- **Login nomor HP dan hak akses berbasis peran.** Aplikasi menyesuaikan sidebar AdminLTE dan memeriksa izin pada rute. Petugas bisa membuka daftar kategori dan layanan. Menu Pengguna dan perubahan data master hanya tersedia untuk Admin.
- **Data master.** Admin mengelola kategori, katalog layanan, dan akun petugas. Form layanan memakai pilihan kategori dan tombol radio untuk jenis layanan, yaitu Penyetelan atau Penggantian. Tarif satuan diisi pada setiap baris order.
- **Order servis dengan beberapa layanan.** Petugas memilih satu kategori, lalu menambah atau menghapus baris layanan dari kategori itu di form. Server mencatat petugas, menerbitkan nomor harian `SRV-YYYYMMDD-XXXX` berdasarkan waktu Jakarta, dan menghitung total dari jumlah dikali tarif satuan setiap baris. Header dan detail disimpan dalam satu `DB::transaction()`.
- **Finalisasi order.** Order dimulai sebagai **Draf** dan langsung beralih ke **Final** saat pengguna memilih **Finalkan**. Laravel Policy membatasi aksi ubah, hapus, dan finalisasi pada Draf sesuai hak akses. Setelah Final, aksi ubah dan hapus dikunci di antarmuka dan di server, termasuk bagi Admin.
- **Foto kondisi sepeda.** Order dapat menyimpan foto opsional berformat JPG, JPEG, atau PNG hingga 2 MiB. Foto bisa dilihat dari detail order. Saat foto diganti, aplikasi menghapus file lama setelah perubahan berhasil disimpan.
- **Rekap bulanan dan PDF.** Pilih bulan servis untuk melihat jumlah Draf dan Final serta total dan rata-rata biaya order Final per kategori. Rekap web dan cetak memakai filter yang sama dan agregasi Eloquent `withCount`, `withSum`, dan `withAvg`. PDF dibuka langsung di peramban melalui `spipu/html2pdf`.
- **REST API dengan Laravel Sanctum.** Login memakai nomor HP untuk mendapatkan Bearer token. Klien dapat melihat daftar dan detail order serta membuat order baru. Data order dikirim sebagai JSON Resource.

## Skenario uji coba

1. **Masuk sebagai Admin.** Buka **Kategori Layanan**, **Layanan**, dan **Pengguna**. Periksa kategori Rem dan layanan **Setel rem** serta **Ganti kampas rem** pada data seeder.
2. **Keluar lalu masuk sebagai Petugas.** Buka **Order Servis** dan buat order baru. Isi tanggal dan kode sepeda, pilih kategori **Rem**, lalu tambahkan kedua layanan tadi beserta jumlah dan tarif satuannya. Unggah sebuah foto dan simpan. Periksa nomor nota, pencatat, total biaya, dan status **Draf**.
3. **Ganti foto.** Buka detail order yang baru dibuat, pilih **Ubah**, unggah foto lain, dan simpan. Periksa foto pengganti pada detail order.
4. **Finalkan order.** Dari detail order, pilih **Finalkan** dan konfirmasi. Periksa perubahan status menjadi **Final** serta hilangnya aksi ubah dan hapus.
5. **Cetak rekap.** Buka **Rekap Bulanan**, pilih bulan yang sesuai dengan tanggal servis, lalu klik **Tampilkan**. Pastikan order masuk ke hitungan Final pada kategori Rem. Pilih **Cetak PDF** untuk membuka laporan periode yang sama.

## REST API

Gunakan header `Accept: application/json`. Semua endpoint selain login memerlukan `Authorization: Bearer <token>`.

| Metode | Endpoint | Kegunaan |
| --- | --- | --- |
| POST | `/api/login` | Kirim `phone`, `password`, dan `perangkat` untuk mendapatkan `token` dan profil `user`. |
| GET | `/api/user` | Lihat ID, nama, nomor HP, dan peran pemilik token. |
| GET | `/api/order-servis` | Tampilkan daftar order, 10 per halaman. Gunakan `?status=draf` atau `?status=final` untuk memfilter. |
| GET | `/api/order-servis/{id}` | Ambil detail order berdasarkan ID, termasuk baris layanan. |
| POST | `/api/order-servis` | Buat order Draf. Kirim `tanggal_servis`, `kode_sepeda`, `kategori_layanan_id`, dan daftar `detail` berisi `layanan_id`, `jumlah`, serta `tarif_satuan`. `catatan` dan `foto` bersifat opsional. Gunakan multipart form jika menyertakan foto. |
| POST | `/api/logout` | Cabut token yang dipakai pada permintaan ini. |

Contoh PowerShell berikut mengirim payload login dengan `curl.exe`, membaca token dari respons, lalu menampilkan daftar order.

```powershell
$baseUrl = 'https://bengkel-sepeda-omega.vercel.app'
$login = curl.exe --silent --show-error --fail-with-body "$baseUrl/api/login" `
  -H 'Accept: application/json' `
  --data-urlencode 'phone=081000000002' `
  --data-urlencode 'password=Simulasi-Servis-123!' `
  --data-urlencode 'perangkat=Uji README' | ConvertFrom-Json

curl.exe "$baseUrl/api/order-servis" `
  -H 'Accept: application/json' `
  -H "Authorization: Bearer $($login.token)"
```

Setelah selesai, cabut token uji.

```powershell
curl.exe -X POST "$baseUrl/api/logout" `
  -H 'Accept: application/json' `
  -H "Authorization: Bearer $($login.token)"
```

## Menjalankan di komputer lokal

Siapkan **PHP 8.4** (manifest mendukung PHP 8.3+), **Composer**, `gd`, `mbstring`, serta `pdo_sqlite` atau `pdo_mysql` sesuai pilihan database. Aset AdminLTE sudah tersedia di `public/dist`. Bootstrap dan Bootstrap Icons dimuat dari CDN.

1. **Klon repositori dan siapkan aplikasi.** Jalankan perintah berikut di PowerShell.

   ```powershell
   git clone https://github.com/MDaffaFadillah/bengkel-sepeda.git
   Set-Location bengkel-sepeda
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

2. **Atur database dan akun uji di `.env`.**

   - **SQLite.** Buat file kosong dengan `New-Item -ItemType File database/database.sqlite`. Set `DB_CONNECTION=sqlite` dan hapus baris `DB_DATABASE` dari konfigurasi contoh agar Laravel memakai `database/database.sqlite`.
   - **MySQL atau MariaDB.** Buat database lokal kosong, misalnya `uas_bengkel_sepeda`. Set `DB_CONNECTION=mysql`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan koneksi lokal Anda.

   Biarkan `APP_ENV=local` dan isi `BENGKEL_DEMO_PASSWORD=Simulasi-Servis-123!` agar sandi akun lokal cocok dengan tabel akun uji.

3. **Jalankan migrasi dan server.** Gunakan `migrate:fresh` hanya untuk database latihan yang boleh dihapus karena perintah itu membuat ulang seluruh tabel.

   ```powershell
   php artisan migrate:fresh --seed
   php artisan storage:link
   php artisan serve
   ```

   Buka [http://127.0.0.1:8000](http://127.0.0.1:8000).

4. **Jalankan pengujian otomatis** dari terminal lain di folder proyek. Konfigurasi PHPUnit menggunakan SQLite in-memory secara default, sehingga pengujian membutuhkan ekstensi `pdo_sqlite`.

   ```powershell
   php artisan test --without-tty
   ```

## Arsitektur produksi

Demo menggunakan container **FrankenPHP dengan PHP 8.4** di Vercel. Laravel terhubung ke **Supabase PostgreSQL** melalui pooler **Supavisor**. Foto disimpan di **Supabase Storage** lewat antarmuka yang kompatibel dengan S3, sehingga foto tetap tersedia saat container diganti atau aplikasi dideploy ulang.
