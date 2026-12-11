# Istana Frozen Food — SPK Prioritas Restok (Laravel)

Aplikasi web Sistem Penunjang Keputusan (SPK) untuk menentukan prioritas restok produk pada **Istana Frozen Food** menggunakan metode **Simple Additive Weighting (SAW)** berbasis **Laravel 10**, MySQL, Tailwind CSS, dan JavaScript.

## Fitur Utama

- **Login Admin:** Autentikasi sesi sebelum mengakses dashboard.
- **Dashboard Prioritas SPK:** Ringkasan status stok (*Kritis*, *Peringatan*, *Aman*) dan tabel peringkat global hasil perhitungan SAW.
- **Inventori Produk (CRUD):** Tambah, ubah, hapus produk beserta foto (Base64) yang tersimpan di MySQL.
- **Kelola Kategori:** Manajemen daftar kategori produk.
- **Bobot Kriteria SAW:** Pengaturan bobot 4 kriteria (*Jumlah Stok* [Cost], *Kecepatan Jual* [Benefit], *Masa Simpan* [Benefit], *Harga Produk* [Cost]) dengan total 100%.
- **Analisis SAW:** Tampilan kartu detail skor dan status tiap produk.
- **Pengaturan Sistem:** Ubah nama toko dan kredensial login admin.

## Struktur Utama Proyek

```text
├── .env                                    # Konfigurasi environment & database (db_istana_frozen)
├── app/
│   ├── Models/Product.php                  # Model Eloquent untuk tabel tb_produk
│   └── Http/Controllers/ProductController.php  # Controller halaman utama & API CRUD
├── routes/
│   ├── web.php                             # Route halaman utama (/)
│   └── api.php                             # Route API (/api/tampil, /api/simpan, /api/hapus)
├── resources/views/
│   ├── index.blade.php                     # Layout utama Blade
│   └── partials/                           # Komponen Blade (login, sidebar, modal, tabs)
└── public/assets/
    ├── css/style.css                       # Stylesheet eksternal
    └── js/                                 # JavaScript modular (config, api, saw, render, main)
```

## Cara Menjalankan di Laragon

1. Pastikan layanan **Apache** dan **MySQL** di Laragon sudah berjalan.
2. Pastikan database `db_istana_frozen` dan tabel `tb_produk` sudah tersedia di phpMyAdmin.
3. Cek konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_istana_frozen
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buka melalui virtual host Laragon (atau `http://localhost/spk_frozen/public/`).
   Bisa juga dijalankan via terminal Laragon:
   ```bash
   php artisan serve
   ```
   lalu buka `http://127.0.0.1:8000`.
