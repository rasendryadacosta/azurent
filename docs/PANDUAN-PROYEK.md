# Panduan proyek Azurent

Azurent dibuat untuk demo UAS dengan Laravel, Blade, dan PostgreSQL. Panduan ini menjelaskan fitur yang akan dikerjakan dari starter agar setiap anggota memakai istilah dan alur yang sama. Lihat [README](../README.md) untuk menjalankan repo.

## Hak akses

| Role | Akses |
|---|---|
| Guest | Buka beranda, cari alat, filter kategori, lihat detail, tarif, dan ringkasan ketersediaan, lalu daftar atau login. |
| Penyewa | Buka dashboard dan riwayat sendiri, pesan, bayar simulasi, lihat kode sewa, dan laporkan kerusakan pada unit dari sewanya. |
| Admin | Kelola data master, lihat pesanan dan pembayaran, catat serah terima serta pengembalian, tindak lanjuti laporan kerusakan, dan buka rekap. |

Registrasi publik membuat akun Penyewa. Middleware membatasi rute dan server mengecek kepemilikan saat menerima permintaan. Rute privat mengarahkan Guest ke login. Akun yang sudah login tetapi tidak berhak mendapat respons 403.

## Data master dan transaksi

| Kode | Master | Isi |
|---|---|---|
| M1 | Alat | Produk sewaan, kategori, foto, deskripsi, dan tarif harian. |
| M2 | Kategori | Kelompok alat seperti kamera, lensa, dan audio. |
| M3 | Unit Alat | Barang fisik per kode unit, kondisi, dan statusnya. Satu produk alat bisa punya beberapa unit. |

Admin bisa tambah, lihat, ubah, dan hapus data pada ketiga master. Daftarnya memakai pencarian dan pagination. Gunakan resource controller, validasi server, migration, model, dan seeder. Jika data masih dirujuk transaksi, cegah penghapusan dan tampilkan pesan yang jelas.

| Kode | Transaksi | Alur |
|---|---|---|
| T1 | Pemesanan | Penyewa memilih alat, jumlah, dan periode. Server mengecek ketersediaan, menghitung total, dan menyimpan pesanan serta detail lewat `DB::transaction()`. Status pesanan menjadi **Menunggu Bayar**. |
| T2 | Pembayaran simulasi | Penyewa menekan **Bayar (Simulasi)** pada pesanannya. Server mengecek ulang ketersediaan, lalu mencatat pembayaran, mengalokasikan unit, dan mengubah status ke **Lunas** dalam satu transaksi database. Satu pesanan punya paling banyak satu pembayaran. |
| T3 | Serah terima | Admin memeriksa kode sewa, status Lunas, dan kesiapan unit. Setelah kondisi awal semua unit dicatat, pesanan menjadi **Berjalan** dan unit menjadi **Disewa**. |
| T4 | Pengembalian | Admin mencatat satu pengembalian untuk seluruh unit. Unit yang baik kembali **Tersedia**, unit rusak masuk **Perawatan**, dan pesanan menjadi **Selesai**. |
| T5 | Laporan kerusakan | Penyewa melapor untuk unit yang diterimanya. Admin mencatat tindak lanjut dan status. Penyewa bisa membaca hasilnya di dashboard. |

Tanggal mulai dan tanggal akhir sama-sama dihitung. Total sewa berasal dari jumlah unit × hari sewa × tarif harian yang disimpan di detail pesanan. Pesanan Menunggu Bayar belum mengalokasikan unit. Pas pembayaran simulasi dijalankan, unit yang sedang dirawat atau sudah dialokasikan pada pesanan Lunas atau Berjalan dengan tanggal bertumpuk tidak dapat dipilih. Kunci baris unit dalam transaksi saat mengecek ulang dan menyimpan alokasi supaya dua pembayaran yang bersamaan tidak memakai unit yang sama.

Setelah pembayaran tercatat Lunas, tampilkan kode sewa dan alamat toko. Penyewa bisa langsung ke toko. Kalau ingin COD, tautan WhatsApp digunakan untuk menyepakati waktu dan tempat serah terima.

## Cara kerja aplikasi

- Simpan role dan relasinya ke pengguna di database. Gunakan hash untuk kata sandi dan `@csrf` pada form.
- Gunakan Query Builder Laravel pada PostgreSQL untuk ketersediaan, transaksi, dan rekap. Pertahankan relasi model Eloquent antara Kategori, Alat, dan Unit Alat.
- Catat pelaku, waktu, dan kaitan ke data master pada T1–T5. Detail pesanan menunjuk ke Alat. Alokasi pembayaran, detail serah terima, detail pengembalian, dan laporan kerusakan menunjuk ke Unit Alat.
- Rekap Admin memakai data pesanan Selesai. Filter berdasarkan tanggal mulai, lalu tampilkan jumlah unit dan nilai sewa per kategori dengan Query Builder. Hitung setiap detail sekali.
- Gunakan layout Blade bersama. Setiap PIC mengerjakan migration, model, controller, validasi, tampilan, dan pengujian untuk bagiannya.

## Pembagian kerja

| Anggota | Bagian | Tanggung jawab tambahan |
|---|---|---|
| Alvito | M1 Alat dan T1 Pemesanan | Repo dan branch, autentikasi, RBAC, dan akun seeder. |
| Daffa | M2 Kategori dan T2 Pembayaran simulasi | Layout Blade, halaman Guest, dan dashboard Admin serta Penyewa. |
| Fadhil | M3 Unit Alat dan T3 Serah terima | ERD, pengujian otomatis, README, dan Docker opsional. |
| Fakhri | T4 Pengembalian dan T5 Laporan kerusakan | Rekap Query Builder dan review pull request. |

## Branch dan pull request

Mulai dari `main` yang sudah diperbarui. Buat branch per tugas, misalnya `fitur/t1-pemesanan`.

```powershell
git switch main
git pull --ff-only
git switch -c fitur/t1-pemesanan
```

Sepakati nama tabel, foreign key, dan status jika pekerjaan menyentuh fitur anggota lain. Setelah uji berhasil, push branch dan buka pull request ke `main`. Tulis ringkasan perubahan, migration yang ditambahkan, cara menguji, dan hasil uji. Minta review sebelum merge.

## Cek sebelum demo

1. Jalankan dari clone baru dengan database latihan PostgreSQL dan data seeder.
2. Uji akses Guest, Admin, dan dua akun Penyewa. Coba buka pesanan orang lain dan rute Admin dari akun Penyewa.
3. Buat pesanan berisi beberapa alat. Uji ketersediaan tanggal, pembayaran ganda, bentrok unit, dan pesan jika stok kurang.
4. Siapkan contoh satu sewa dari Lunas sampai Selesai. Periksa unit yang tersedia kembali dan unit yang masuk Perawatan.
5. Coba laporan kerusakan dari Penyewa, tindak lanjuti sebagai Admin, dan cocokkan hasil rekap dengan data demo.
6. Lengkapi README dengan ERD dan akun demo setelah migration dan seeder terkait sudah dibuat. Setiap anggota menyiapkan penjelasan singkat untuk bagiannya.

Acuan kerja tim ada di [to-do Azurent](https://docs.google.com/spreadsheets/d/1D5b5W1AC7QpZkJRUPR9-aiF_fPEeSF6wbqXQ_GFP6M8/edit). [Katalog ImajiRent](https://www.imajirent.com/equipment) menjadi acuan untuk susunan kategori, pencarian, dan kartu alat.
