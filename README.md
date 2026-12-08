# Aplikasi Surat Pesanan (Sales Order) & Kalkulasi Biaya Ekspedisi

Aplikasi web internal berbasis Laravel untuk mencatat Surat Pesanan (SP) pelanggan, menghitung nilai DPP, mengonversi kuantitas pesanan (`BTL`/`DOS`) ke dalam karton (`KRT`), berat (`kg`), dan kubikasi (`m3`), menghitung biaya pengiriman multi-ekspedisi (skema transit), serta menghitung **Cost Ratio** pengiriman.

## Fitur Utama

- **Autentikasi Pengguna:** Halaman login (`/login`) dengan session guard Laravel.
- **Daftar Surat Pesanan (`/sales-orders`):** Riwayat SP lengkap dengan total DPP, berat, kubikasi, rute ekspedisi, total biaya ekspedisi, dan Cost Ratio.
- **Input Surat Pesanan (`/sales-orders/create`):**
    - Tabel dinamis baris produk (tambah/hapus baris) dengan badge satuan otomatis (`BTL`/`DOS`).
    - Kalkulasi _real-time_ di sisi klien (ES Module) yang identik dengan perhitungan backend.
    - Simulasi multi-ekspedisi transit dengan pemilihan otomatis tarif terbesar (`max(cost_kg, cost_m3)`) untuk ekspedisi yang memiliki dua jenis tarif.
- **Detail Surat Pesanan (`/sales-orders/{id}`):** Rincian item, konversi karton, perhitungan per ekspedisi transit, serta ringkasan Cost Ratio.

## Persyaratan Sistem

- PHP >= 8.3
- Composer
- Node.js & npm
- MySQL / PostgreSQL

## Panduan Instalasi

1. **Clone repository & masuk ke direktori proyek:**

    ```bash
    git clone <repository-url>
    cd website-sales-order
    ```

2. **Install dependensi backend dan frontend:**

    ```bash
    composer install
    npm install
    ```

3. **Konfigurasi environment:**

    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

    Sesuaikan konfigurasi database pada `.env` (default menggunakan SQLite).

4. **Jalankan migrasi dan seeder:**

    ```bash
    php artisan migrate --seed
    ```

    Seeder akan mengisi data default:
    - **User:** `admin@example.com` / password: `password` (`Admin Logistik`)
    - **Customer:** 5 data dummy (`CUST-001` s/d `CUST-005`)
    - **Master Produk:** 8 produk sesuai spesifikasi
    - **Master Ekspedisi:** 5 ekspedisi beserta tarif `rate_per_kg` dan `rate_per_m3`

5. **Build aset frontend:**

    ```bash
    npm run build
    ```

6. **Jalankan server pengembangan:**
    ```bash
    php artisan serve
    ```
    Akses aplikasi melalui `http://localhost:8000`.

## Pengujian

Jalankan automated test untuk memverifikasi rumus kalkulasi dan alur transaksi:

```bash
php artisan test
```
