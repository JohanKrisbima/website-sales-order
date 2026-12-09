# Aplikasi Surat Pesanan (Sales Order) & Kalkulasi Biaya Ekspedisi

Aplikasi web internal berbasis Laravel untuk mencatat Surat Pesanan (SP) pelanggan, menghitung nilai DPP, mengonversi kuantitas pesanan (`BTL`/`DOS`) ke dalam karton (`KRT`), berat (`kg`), dan kubikasi (`m3`), menghitung biaya pengiriman multi-ekspedisi (skema transit), serta menghitung **Cost Ratio** pengiriman.

## Fitur Utama

- **Autentikasi Pengguna:** Halaman login (`/login`) dengan session guard Laravel.
- **Daftar Surat Pesanan (`/sales-orders`):** Riwayat SP lengkap dengan total DPP, berat, kubikasi, rute ekspedisi, total biaya ekspedisi, dan Cost Ratio.
- **Input Surat Pesanan (`/sales-orders/create`):**
    - Tabel dinamis baris produk (tambah/hapus baris) dengan badge satuan otomatis (`BTL`/`DOS`) serta validasi anti-duplikasi produk.
    - Kalkulasi *real-time* di sisi klien (ES Module) yang identik dengan perhitungan backend.
    - Simulasi multi-ekspedisi transit dengan pemilihan otomatis tarif terbesar (`max(cost_kg, cost_m3)`) untuk ekspedisi yang memiliki dua jenis tarif.
- **Detail Surat Pesanan (`/sales-orders/{id}`):** Rincian item, jumlah karton hasil konversi, perhitungan per ekspedisi transit, serta ringkasan Cost Ratio.
- **Master Data CRUD (`/customers`, `/products`, `/expeditions`):** Pengelolaan data Customer, Produk, dan Ekspedisi.

## Persyaratan Sistem

- PHP >= 8.3
- Composer
- Node.js & npm
- PostgreSQL / MySQL

## Panduan Instalasi

1. **Clone repository & masuk ke direktori proyek:**

    ```bash
    git clone <repository-url>
    cd website-sales-order
    ```

2. **Install dependensi backend (PHP) dan frontend (JS/CSS):**

    ```bash
    composer install
    npm install
    ```

3. **Buat dan konfigurasi file environment (`.env`):**

    Salin file template `.env.example` menjadi `.env` (file konfigurasi lokal yang berisi kunci aplikasi dan kredensial database):

    - **Linux / macOS / Git Bash / PowerShell:**
      ```bash
      cp .env.example .env
      ```
    - **Windows Command Prompt (CMD):**
      ```cmd
      copy .env.example .env
      ```

    Lalu buat *application key* Laravel:
    ```bash
    php artisan key:generate
    ```

    Buka file `.env` dan sesuaikan koneksi database (contoh untuk PostgreSQL):
    ```env
    DB_CONNECTION=pgsql
    DB_HOST=127.0.0.1
    DB_PORT=5432
    DB_DATABASE=website_sales_order
    DB_USERNAME=postgres
    DB_PASSWORD=password_anda
    ```
    Pastikan database `website_sales_order` sudah dibuat terlebih dahulu di PostgreSQL/MySQL.

4. **Jalankan migrasi tabel dan pengisian data awal (seeder):**

    ```bash
    php artisan migrate --seed
    ```

    Seeder akan mengisi data default:
    - **User:** `admin@example.com` / password: `password` (`Admin Logistik`)
    - **Customer:** 5 data dummy (`CUST-001` s/d `CUST-005`)
    - **Master Produk:** 8 produk sesuai spesifikasi
    - **Master Ekspedisi:** 5 ekspedisi beserta tarif `rate_per_kg` dan `rate_per_m3`

5. **Compile aset frontend (Tailwind CSS & JavaScript):**

    ```bash
    npm run build
    ```

6. **Jalankan server aplikasi:**

    ```bash
    php artisan serve
    ```

    Buka browser dan akses `http://localhost:8000`, lalu login menggunakan akun default di atas.

## Pengujian

Jalankan automated test untuk memverifikasi rumus kalkulasi dan alur transaksi:

```bash
php artisan test
```
