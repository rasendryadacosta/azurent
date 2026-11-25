# Azurent

Azurent adalah proyek UAS persewaan alat multimedia berbasis web. Penyewa memilih alat dan tanggal, lalu menyelesaikan pembayaran simulasi di web. Setelah lunas, penyewa bisa datang ke toko dengan kode sewa atau menghubungi WhatsApp untuk mengatur titik temu COD.

Repo ini berisi aplikasi Laravel 12 dengan autentikasi Admin dan Penyewa, contoh konfigurasi PostgreSQL, dan panduan proyek. Katalog, master, dan transaksi dikerjakan oleh tim sesuai [panduan proyek](docs/PANDUAN-PROYEK.md).

## Menjalankan di Windows

Siapkan PHP 8.2 atau lebih baru dengan ekstensi `pdo_pgsql`, Composer, PostgreSQL, dan Git. Untuk membangun aset Vite, gunakan Node.js 22 LTS mulai versi 22.12 dan npm.

1. Clone repo lalu masuk ke folder proyek dari PowerShell.

   ```powershell
   git clone https://github.com/rasendryadacosta/azurent.git
   Set-Location azurent
   ```

   Pasang dependensi dan buat konfigurasi lokal. Jalankan `Copy-Item` dan `key:generate` saat menyiapkan proyek untuk pertama kali.

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

2. Buat database kosong bernama `azurent` lewat pgAdmin atau psql. Buka `.env` dan sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan PostgreSQL lokal. Pakai `DB_CONNECTION=pgsql` dan gunakan akun yang boleh membuat tabel di database itu.

3. Jalankan migration dan seeder role.

   ```powershell
   php artisan migrate --seed
   ```

4. Kalau halaman yang sedang dikerjakan memakai aset Vite, instal dan build asetnya.

   ```powershell
   npm.cmd ci
   npm.cmd run build
   ```

5. Jalankan server lokal dan buka alamat yang muncul di terminal, biasanya `http://127.0.0.1:8000`.

   ```powershell
   php artisan serve
   ```

6. Dari terminal lain di folder proyek, jalankan pengujian aplikasi. Pengujian bawaan memakai SQLite dalam memori dan memerlukan ekstensi `pdo_sqlite`.

   ```powershell
   php artisan test
   ```

Simpan pengaturan dan kredensial lokal di `.env`. Gunakan `.env.example` untuk memberi contoh konfigurasi kepada tim.

## Akses dan akun demo

Pengunjung bisa membuka beranda dan mendaftar di `/register`. Pendaftaran publik membuat akun Penyewa. Pengguna yang masuk diarahkan ke dashboard sesuai role. Rute Admin dimulai dari `/admin` dan rute Penyewa dari `/penyewa`. Jika role tidak sesuai, aplikasi menampilkan 403.

Buat akun demo dengan perintah berikut saat `APP_ENV` bernilai `local` atau `testing`.

```powershell
php artisan db:seed --class=DemoUserSeeder
```

| Email | Role |
|---|---|
| admin@azurent.test | Admin |
| penyewa1@azurent.test | Penyewa |
| penyewa2@azurent.test | Penyewa |

Ketiga akun demo memakai kata sandi `DemoAzur3nt2026!`. Seeder melewati alamat email yang sudah ada.

## Panduan kerja tim

- [Panduan proyek](docs/PANDUAN-PROYEK.md) memuat hak akses, tiga data master, lima transaksi, jobdesk, dan alur pull request.
- [To-do Azurent](https://docs.google.com/spreadsheets/d/1D5b5W1AC7QpZkJRUPR9-aiF_fPEeSF6wbqXQ_GFP6M8/edit) memuat PIC, prasyarat, dan kriteria selesai.
