# Product Requirements Document (PRD)

**Nama Proyek:** Aplikasi Surat Pesanan (Sales Order) & Kalkulasi Biaya Ekspedisi  
**Tech Stack:** Laravel (Latest Stable), Blade, Vanilla JS (ES Modules), Tailwind CSS + Custom CSS, PostgreSQL / MySQL  
**Target Penyelesaian:** Sebelum Senin, 14 Desember 2026 pukul 12.00 WIB

---

## 1. Tujuan & Ruang Lingkup

Membangun aplikasi web internal sederhana untuk mencatat Surat Pesanan (SP) pelanggan, menghitung nilai DPP per baris dan total, mengonversi kuantitas pesanan (BTL/DOS) ke dalam berat (kg) dan kubikasi (m³) berbasis karton (KRT), menghitung biaya pengiriman dari satu atau lebih ekspedisi (skema transit), serta menghitung _Cost Ratio_ pengiriman.

### Aturan Global

1. **Aturan Pembulatan:** Seluruh hasil kalkulasi angka desimal wajib menggunakan pembulatan standar (_rounding_) **2 angka di belakang koma** (`round($value, 2)`).
2. **Autentikasi:** Wajib memiliki halaman _login_ (menggunakan Laravel Breeze).
3. **Database Seeder:** Wajib menyediakan _seeder_ lengkap untuk data User, Customer (dummy), Master Produk, dan Master Ekspedisi sesuai dokumen spesifikasi.
4. **Deliverables:** Repository GitHub berisi _source code_ lengkap beserta file `README.md` (panduan instalasi dan penggunaan singkat).

---

## 2. Coding Standards & Architecture Rules (WAJIB DIPATUHI)

1. **Strict Separation of Concerns (Blade vs CSS/JS):**
    - File `.blade.php` **DILARANG KERAS** mengandung tag `<style>...</style>`, atribut `style="..."` (_inline CSS_), tag `<script>...</script>` (_inline JS_), maupun _inline event handler_ seperti `onclick="..."` atau `onchange="..."`.
    - Seluruh _custom CSS_ wajib ditempatkan di file terpisah di dalam folder `resources/css/` (misal: `resources/css/glassmorphism.css` dan `resources/css/sales-order.css`) dan di-import melalui `resources/css/app.css`.
    - Seluruh logika JavaScript (kalkulasi _real-time_ baris produk, pemilihan multi-ekspedisi, tambah/hapus baris dinamis) wajib ditempatkan secara terpisah di folder `resources/js/` (misal: `resources/js/sales-order-form.js`) menggunakan _ES Modules_ dan `addEventListener`, lalu di-load via `@vite`.
2. **Data Passing ke JavaScript (Tanpa Inline Script):**
    - Untuk mengirim data master produk dan ekspedisi dari Laravel ke JavaScript, gunakan atribut `data-*` pada elemen kontainer HTML utama (contoh: `data-products="{{ json_encode($products) }}"` dan `data-expeditions="{{ json_encode($expeditions) }}"`), lalu baca melalui `element.dataset` di dalam file `resources/js/sales-order-form.js`.
3. **Backend Clean Code (Service & Request Pattern):**
    - **Thin Controller:** Controller tidak boleh berisi logika rumus perhitungan yang panjang. Pisahkan seluruh kalkulasi Surat Pesanan ke dalam dedicated **Service Class**: `app/Services/SalesOrderCalculatorService.php`.
    - **Form Request Validation:** Gunakan `app/Http/Requests/StoreSalesOrderRequest.php` untuk memvalidasi seluruh input form.
    - **Database Transaction:** Penyimpanan header `sales_orders`, detail `sales_order_items`, dan pivot `sales_order_expeditions` wajib dibungkus dalam `DB::transaction()`.

---

## 3. Skema Database & Master Data (Seeder)

### A. Tabel `users` (Autentikasi)

- Buat 1 akun default pada `DatabaseSeeder` / `UserSeeder` untuk pengujian:
    - **Name:** `Admin Logistik`
    - **Email:** `admin@example.com`
    - **Password:** `password`

### B. Tabel `customers` (Dummy Bebas)

- Kolom: `id`, `code` (string, unique), `name` (string), `address` (text, nullable), `phone` (string, nullable), `timestamps`.
- Seed minimal 5 data customer contoh pada `CustomerSeeder`:
    1. `CUST-001` — PT Sumber Sehat Abadi
    2. `CUST-002` — Apotek Kimia Farma Sejahtera
    3. `CUST-003` — CV Mitra Medika Nusantara
    4. `CUST-004` — PT Karya Farma Utama
    5. `CUST-005` — Toko Obat Sehat Sentosa

### C. Tabel `products` (Master Produk)

- Kolom:
    - `id`
    - `code` (string, unique)
    - `description` (string)
    - `unit` (string — satuan terkecil: `BTL` / `DOS`)
    - `cubic_unit` (string — satuan kubikasi: `KRT`)
    - `weight_kg_per_carton` (decimal 10,3)
    - `volume_m3_per_carton` (decimal 10,4)
    - `conversion` (integer — isi per karton)
    - `unit_price` (decimal 15,2)
    - `timestamps`

- **Data Seeder Wajib (`ProductSeeder`):**

| code          | description                          | unit | cubic_unit | weight_kg_per_carton | volume_m3_per_carton | conversion | unit_price |
| :------------ | :----------------------------------- | :--- | :--------- | :------------------- | :------------------- | :--------- | :--------- |
| `J1.2.ALK.03` | ALKOHOL 70% @1000 ML                 | BTL  | KRT        | 15.11                | 0.037                | 15         | 1200       |
| `J4.2.PCT.02` | PARACETAMOL SIRUP OGB @60 ML-48 BTL  | BTL  | KRT        | 4.59                 | 0.012                | 48         | 1500       |
| `J4.2.PCD.02` | PIMTRAKOL RASA CHERRY @60 ML-48 BTL  | BTL  | KRT        | 6.41                 | 0.018                | 50         | 1600       |
| `J4.2.PLD.02` | PIMTRAKOL RASA LEMON @60 ML - 48 BTL | BTL  | KRT        | 6.41                 | 0.018                | 50         | 1600       |
| `J5.6.PCT.01` | PARACETAMOL 500 MG 10 STRIP @10 KAP  | DOS  | KRT        | 7.36                 | 0.063                | 64         | 800        |
| `J1.2.ALK.01` | ALKOHOL 70% @100 ML                  | BTL  | KRT        | 10.37                | 0.022                | 96         | 150        |
| `J4.2.PPA.02` | PIMACOLIN PLUS RASA APEL @60 ML      | BTL  | KRT        | 8.56                 | 0.023                | 96         | 1550       |
| `J4.2.PMM.02` | PIMACOLIN RASA MILK @60 ML           | BTL  | KRT        | 8.56                 | 0.023                | 96         | 1550       |

### D. Tabel `expeditions` (Master Ekspedisi)

- Kolom:
    - `id`
    - `name` (string)
    - `rate_per_kg` (decimal 15,2, nullable)
    - `rate_per_m3` (decimal 15,2, nullable)
    - `timestamps`

- **Data Seeder Wajib (`ExpeditionSeeder`):**

| name                   | rate_per_kg | rate_per_m3 |
| :--------------------- | :---------- | :---------- |
| SAMUDRA INDO PERSADA   | `null`      | 865000      |
| CIPTA SAMUDRA LESTARI  | `null`      | 700000      |
| DEPO SRIL KALIMAS BARU | `null`      | 750000      |
| KK EKSPRESS            | 3800        | 810000      |
| LINTAS SAMUDERA JAYA   | 3200        | `null`      |

### E. Tabel Transaksi Surat Pesanan

1. **`sales_orders`:**
    - `id`
    - `order_number` (string, unique, auto-generated misal `SP-202612-0001`)
    - `order_date` (date)
    - `customer_id` (foreignId -> `customers`)
    - `total_dpp` (decimal 15,2)
    - `total_weight_kg` (decimal 12,2)
    - `total_volume_m3` (decimal 12,2)
    - `total_expedition_cost` (decimal 15,2)
    - `cost_ratio` (decimal 8,2 — dalam persen)
    - `created_by` (foreignId -> `users`)
    - `timestamps`
2. **`sales_order_items`:**
    - `id`
    - `sales_order_id` (foreignId -> `sales_orders`, cascadeOnDelete)
    - `product_id` (foreignId -> `products`)
    - `qty` (integer — input dalam satuan terkecil `unit`: BTL/DOS)
    - `unit_price` (decimal 15,2 — snapshot harga satuan saat transaksi)
    - `subtotal_dpp` (decimal 15,2)
    - `carton_qty` (decimal 10,2)
    - `subtotal_weight_kg` (decimal 12,2)
    - `subtotal_volume_m3` (decimal 12,2)
    - `timestamps`
3. **`sales_order_expeditions` (Pivot Multi-Ekspedisi / Transit):**
    - `id`
    - `sales_order_id` (foreignId -> `sales_orders`, cascadeOnDelete)
    - `expedition_id` (foreignId -> `expeditions`)
    - `calculated_kg_cost` (decimal 15,2, default 0)
    - `calculated_m3_cost` (decimal 15,2, default 0)
    - `selected_cost` (decimal 15,2 — biaya terpilih untuk ekspedisi ini)
    - `charge_basis` (string — `'KG'` atau `'M3'`)
    - `timestamps`

---

## 4. Rumus & Logika Bisnis (Wajib Akurat)

### A. Perhitungan Per Baris Produk (`sales_order_items`)

User menginputkan kuantitas (`qty`) dalam satuan terkecil (`BTL` atau `DOS`), lalu sistem mengonversinya ke Karton (`KRT`) untuk menghitung berat dan kubikasi:

1. `subtotal_dpp = round(qty * unit_price, 2)`
2. `carton_qty = qty / conversion` _(gunakan nilai presisi sebelum dikali berat/kubikasi, simpan ke kolom DB sebagai `round(carton_qty, 2)`)_
3. `subtotal_weight_kg = round((qty / conversion) * weight_kg_per_carton, 2)`
4. `subtotal_volume_m3 = round((qty / conversion) * volume_m3_per_carton, 2)`

### B. Perhitungan Total Header (`sales_orders`)

1. `total_dpp = round(sum(subtotal_dpp), 2)`
2. `total_weight_kg = round(sum(subtotal_weight_kg), 2)`
3. `total_volume_m3 = round(sum(subtotal_volume_m3), 2)`

### C. Perhitungan Biaya Ekspedisi (`sales_order_expeditions`)

Satu Surat Pesanan dapat menggunakan **1 atau lebih ekspedisi** (skema transit). Untuk **masing-masing ekspedisi** yang dipilih:

1. Hitung `cost_kg = rate_per_kg !== null ? round(total_weight_kg * rate_per_kg, 2) : 0`
2. Hitung `cost_m3 = rate_per_m3 !== null ? round(total_volume_m3 * rate_per_m3, 2) : 0`
3. Penentuan biaya ekspedisi tersebut (`selected_cost`):
    - Jika hanya punya `rate_per_kg`: `selected_cost = cost_kg` (`charge_basis = 'KG'`)
    - Jika hanya punya `rate_per_m3`: `selected_cost = cost_m3` (`charge_basis = 'M3'`)
    - Jika punya **keduanya** (`rate_per_kg` dan `rate_per_m3` tidak null, contoh: _KK EKSPRESS_): **ambil nilai terbesar** antara `cost_kg` dan `cost_m3` (`max(cost_kg, cost_m3)`), lalu set `charge_basis` sesuai dasar tarif yang menang (`'KG'` atau `'M3'`).
4. **Total Biaya Ekspedisi SP:**
    - `total_expedition_cost = round(sum(selected_cost dari semua ekspedisi yang dipilih), 2)`

### D. Perhitungan Cost Ratio

- `cost_ratio = total_dpp > 0 ? round((total_expedition_cost / total_dpp) * 100, 2) : 0`

---

## 5. Halaman & Antarmuka Pengguna (Fungsionalitas)

1. **Halaman Login (`/login`):** Autentikasi standar Laravel dengan tampilan kartu kaca terpusat.
2. **Halaman Daftar Surat Pesanan (`/sales-orders`):**
    - Menampilkan tabel riwayat SP yang sudah terinput (No. SP, Tanggal, Nama Customer, Rute/Jumlah Ekspedisi, Total DPP, Total Berat Kg, Total Kubikasi m³, Total Biaya Ekspedisi, Cost Ratio %).
    - Tombol **"Buat Surat Pesanan"** dan tombol **"Detail"** pada setiap baris.
3. **Halaman Input Surat Pesanan (`/sales-orders/create`):**
    - Input Tanggal SP dan pilihan Customer (_dropdown_).
    - Tabel dinamis input produk: tombol tambah/hapus baris produk, pemilihan produk, input `Qty` (dengan badge/label satuan otomatis `BTL`/`DOS` sesuai produk terpilih), serta tampilan kalkulasi _real-time_ per baris (Konversi KRT, Harga Satuan, DPP, Berat Kg, Kubikasi m³).
    - Pilihan Multi-Ekspedisi (checkbox/multi-select): menampilkan simulasi kalkulasi masing-masing ekspedisi terpilih (Biaya KG vs Biaya M3, highlight biaya terbesar yang diambil), Total Biaya Ekspedisi, dan persentase **Cost Ratio** secara _real-time_.
    - Saat form disubmit, `SalesOrderCalculatorService` di backend wajib menghitung ulang seluruh nilai dari awal agar akurat dan aman.
4. **Halaman Detail Surat Pesanan (`/sales-orders/{id}`):**
    - Menampilkan informasi lengkap header SP, tabel rincian produk beserta konversi dan sub-totalnya, tabel rincian perhitungan setiap ekspedisi transit yang digunakan, total biaya ekspedisi, dan Cost Ratio.

---

## 6. UI/UX & Visual Design Guidelines (Glassmorphism — No AI Slop)

Seluruh _custom styling_ diletakkan di file terpisah (`resources/css/glassmorphism.css` & `resources/css/sales-order.css`) tanpa inline CSS di Blade:

1. **Refined Glassmorphism Aesthetic:**
    - **Background Canvas:** Latar belakang lembut berbasis _mesh/subtle gradient_ bernuansa _cool slate / soft alabaster_ (`#F1F5F9`, `#E2E8F0`, dengan aksen radial lembut `#DBEAFE` dan `#CCFBF1`) agar efek kaca bersih dan nyaman untuk kerja operasional.
    - **Glass Surface Cards:** Terapkan efek kaca taktil menggunakan `background: rgba(255, 255, 255, 0.72);`, `backdrop-filter: blur(14px);` (`-webkit-backdrop-filter: blur(14px);`), `border: 1px solid rgba(255, 255, 255, 0.85);`, dan bayangan halus `box-shadow: 0 8px 32px rgba(15, 23, 42, 0.06);`.
    - **Input & Form Controls:** Latar semi-transparan `rgba(255, 255, 255, 0.85)` dengan border tipis `rgba(148, 163, 184, 0.35)` dan state `:focus` dengan ring warna _deep navy_ / _teal_ korporat.
2. **Strict "No AI Slop" Rules:**
    - **DILARANG** menggunakan gradasi ungu-biru neon generik, _neon glow_, border pelangi, atau animasi _bouncing/floating_ yang tidak perlu.
    - **Palet Warna Korporat & Logistik:**
        - _Primary Accent:_ Deep Slate / Navy (`#0F172A` / `#1E3A8A`) untuk tombol utama dan judul.
        - _Secondary Accent:_ Deep Teal / Emerald (`#0F766E`) untuk indikator angka finansial dan highlight tarif terpilih.
        - _Neutral Text:_ Charcoal (`#1E293B`) untuk teks utama dan Slate (`#475569`) untuk label (kontras tinggi di atas permukaan kaca).
    - **Tipografi & Angka Presisi:** Gunakan font `Plus Jakarta Sans` atau `Inter`. Wajib terapkan `font-variant-numeric: tabular-nums;` pada seluruh kolom dan ringkasan angka (Qty, DPP, Berat, Kubikasi, Tarif, Cost Ratio) agar deretan angka sejajar vertikal dengan presisi.
    - **Zero Fluff Copywriting:** Tanpa hero banner pemasaran, ilustrasi dekoratif berlebihan, atau emoji di antarmuka aplikasi. Fokus penuh pada kejelasan hierarki tabel dan efisiensi input data.
