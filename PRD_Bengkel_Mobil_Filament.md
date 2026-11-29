# Product Requirement Document (PRD)
## Web Dashboard Pembukuan Bengkel Mobil (Laravel & Filament v3)

---

## 1. Ringkasan Eksekutif (Executive Summary)

### 1.1 Latar Belakang
Banyak bengkel mobil skala mikro/kecil yang masih mencatat transaksi jasa servis, keluar-masuk sparepart, dan nota pembukuan secara manual di buku tulis atau spreadsheet sederhana. Hal ini sering menimbulkan masalah seperti:
- Selisih stok sparepart fisik dan catatan.
- Kesulitan melacak riwayat perawatan mobil pelanggan berulang.
- Perhitungan laba kotor (margin jasa vs margin sparepart) yang tidak akurat.
- Pembuatan invoice memakan waktu dan berisiko salah hitung.

### 1.2 Tujuan Produk
Membangun web aplikasi dashboard operasional & pembukuan terpusat berbasis **Laravel** dan **Filament v3** untuk 1 Super Admin (pemilik bengkel). Sistem ini mengintegrasikan seluruh alur kerja mulai dari penerimaan kendaraan/pelanggan, pengerjaan servis, pemakaian sparepart, hingga terbitnya invoice dan rekapitulasi laba rugi sederhana.

---

## 2. Profil Pengguna & Lingkup Sistem

### 2.1 Target Pengguna
- **Role:** 1 Single Super Admin (Owner / Kasir / Kepala Bengkel).
- **Perangkat Akses:** Laptop / PC desktop kasir dan tablet/smartphone (responsif untuk cek saat inspeksi mobil).
- **Karakteristik:** Membutuhkan antarmuka yang cepat (keyboard-friendly, auto-calculation, minimal klik).

### 2.2 Batasan Sistem (Scope Boundary)
- **Dalam Lingkup (In-Scope):**
  - Master data pelanggan dan kendaraan (relasi 1 pelanggan bisa punya banyak kendaraan).
  - Katalog jasa servis & inventaris sparepart (termasuk harga beli modal dan harga jual).
  - Work Order (Surat Perintah Kerja / Service Entry) terintegrasi dengan pemakaian sparepart.
  - Penjualan langsung sparepart (non-servis / retail part).
  - Auto-deduction stok sparepart saat pengerjaan servis/penjualan.
  - Modul pembuatan dan pencetakan Invoice (PDF / Struk Cetak Kasir).
  - Rekapitulasi pembukuan (arus kas masuk, estimasi laba kotor, piutang).
- **Luar Lingkup (Out-of-Scope untuk MVP):**
  - Multi-cabang / Multi-outlet.
  - Portal pelanggan publik (pelanggan tidak login ke web, hanya menerima invoice fisik/PDF).
  - Integrasi payment gateway otomatis (pembayaran diverifikasi manual: Cash, Transfer, QRIS Statis).
  - Sistem penggajian mekanik kompleks (komisi mekanik bisa dicatat sebagai catatan pengeluaran manual).

---

## 3. Alur Proses Bisnis (Core Workflow)

```mermaid
flowchart TD
    A([Pelanggan Datang]) --> B{Pelanggan Lama?}
    B -- Tidak --> C[Input Data Pelanggan & Kendaraan]
    B -- Ya --> D[Pilih Pelanggan & Kendaraan via Plat Nomor]
    C --> E[Buat Work Order / Tiket Servis]
    D --> E
    E --> F[Input Keluhan & Odometer KM]
    F --> G[Pilih Jasa Servis yang Dikerjakan]
    F --> H[Pilih Sparepart yang Digunakan]
    G --> I[Pengerjaan Selesai]
    H --> I
    I --> J[Generate Invoice & Cek Diskon / Pajak]
    J --> K[Input Pembayaran: Cash / Transfer / QRIS]
    K --> L{Status Pembayaran}
    L -- Lunas --> M[Invoice Lunas & Stok Terpotong Final]
    L -- Belum Lunas / DP --> N[Invoice Piutang]
    M --> O[Cetak Invoice / Kirim PDF via WhatsApp]
    N --> O
```

---

## 4. Kebutuhan Fungsional (Functional Requirements)

### Modul 1: Manajemen Pelanggan & Kendaraan (Customer & Vehicle Management)
* **Kebutuhan:**
  * Satu pelanggan bisa memiliki lebih dari 1 kendaraan (misal: mobil keluarga & mobil operasional).
  * Pencarian cepat berdasarkan **Nomor Polisi (Plat Nomor)**, Nama Pemilik, atau Nomor WhatsApp.
* **Field Pelanggan:** Nama, Nomor WhatsApp/Telepon, Alamat, Catatan Khusus.
* **Field Kendaraan:** Nomor Polisi (Plat Nomor - Unique), Merk (Toyota, Honda, dll), Model/Tipe (Avanza 1.3 G, Civic Turbo), Tahun Pembuatan, Nomor Rangka/Mesin (opsional), Transmisi (Manual/Matic).
* **Fitur Tambahan:** Tombol aksi langsung dari detail kendaraan: "Buat Servis Baru" dan "Lihat Riwayat Servis (Service History)".

### Modul 2: Katalog Jasa Servis (Service Master)
* **Kebutuhan:**
  * Master data jasa perbaikan standar agar admin tidak perlu mengetik ulang harga jasa berulang kali.
* **Field Jasa:** Kode Jasa, Nama Jasa (e.g., Ganti Oli + Filter, Tune Up Mesin 4 Silinder, Kuras Minyak Rem), Kategori, Standar Biaya Jasa (Rp).
* **Fleksibilitas:** Harga jasa dapat diedit secara manual on-the-fly pada saat transaksi berlangsung jika ada tingkat kesulitan khusus.

### Modul 3: Manajemen Inventaris Sparepart (Sparepart & Inventory)
* **Kebutuhan:**
  * Mengelola stok fisik suku cadang, pelumas, dan komponen pengganti.
  * Menghitung nilai laba kotor melalui selisih harga jual dan harga beli.
* **Field Sparepart:**
  * SKU / Part Number (opsional/otomatis).
  * Nama Sparepart (e.g., Oli Shell Helix HX7 10W-40 4L, Kampas Rem Depan Avanza).
  * Kategori (Pelumas, Sistem Rem, Mesin, Kaki-kaki, Kelistrikan).
  * Satuan (Liter, Pcs, Set, Botol).
  * Stok Saat Ini (Integer/Decimal).
  * Stok Minimum (Peringatan / Warning Badge jika stok menipis).
  * Harga Beli Terakhir (Harga Modal).
  * Harga Jual Standar.
* **Fitur Mutasi Stok:**
  * Auto-kurang saat invoice terbit / sparepart ditambahkan ke servis.
  * Form "Restock / Penambahan Stok" untuk mencatat pembelian baru ke supplier.

### Modul 4: Transaksi Servis & Penjualan (Work Order / Service Order)
* **Kebutuhan:**
  * Menjadi inti operasional bengkel yang menggabungkan jasa dan sparepart dalam satu antarmuka terpadu.
* **Struktur Transaksi:**
  1. **Informasi Utama:** Nomor Order (Auto-increment `WO-YYMM-XXXX`), Tanggal Masuk, Pelanggan, Kendaraan, Odometer (KM mobil saat masuk), Status Servis (`Draft`, `Dalam Pengerjaan`, `Menunggu Sparepart`, `Selesai`, `Dibatalkan`).
  2. **Tabel Item Jasa (Repeater Filament):**
     * Dropdown pilih jasa (bisa custom jasa ad-hoc).
     * Biaya Jasa.
     * Catatan/Keluhan teknis.
  3. **Tabel Item Sparepart (Repeater Filament):**
     * Dropdown pilih sparepart (menampilkan sisa stok live).
     * Jumlah (Qty).
     * Harga Satuan (Otomatis terisi dari master, bisa dioverride jika diskon).
     * Subtotal Part.
  4. **Kalkulasi Otomatis:**
     * Total Jasa + Total Sparepart = Subtotal.
     * Diskon (Nominal / Persentase).
     * PPN / Pajak (Opsional, toggleable).
     * Grand Total.

### Modul 5: Invoicing & Kasir (Billing & Payment)
* **Kebutuhan:**
  * Mengubah Work Order menjadi Invoice resmi atau membuat Invoice Penjualan Sparepart langsung (tanpa servis).
* **Fitur:**
  * Nomor Invoice otomatis (`INV-YYYYMM-XXXX`).
  * Status Pembayaran: `Belum Lunas (Unpaid)`, `DP / Sebagian (Partial)`, `Lunas (Paid)`.
  * Metode Pembayaran: Tunai (Cash), Transfer Bank (BCA, Mandiri, dll), QRIS.
  * Kembalian otomatis terhitung jika bayar tunai.
  * Fitur Cetak:
    * Cetak Format A4/A5 PDF (dilengkapi logo bengkel, rincian pengerjaan, garansi servis).
    * Cetak Struk Mini (Thermal 58mm / 80mm) untuk bukti kasir cepat.
    * Tombol "Kirim Invoice WA" yang membuka link `https://wa.me/{nomor}?text={ringkasan_invoice}`.

### Modul 6: Pembukuan & Laporan Keuangan Sederhana
* **Kebutuhan:**
  * Admin dapat mengetahui posisi keuangan tanpa perlu software akuntansi yang rumit.
* **Laporan yang Dihasilkan:**
  1. **Laporan Omzet & Pendapatan:** Total penjualan jasa + total penjualan part dalam rentang tanggal tertentu.
  2. **Laporan Laba Kotor (Gross Profit):**
     $$\text{Laba Kotor} = \text{Total Pendapatan Jasa} + \sum (\text{Harga Jual Part} - \text{Harga Beli Part}) - \text{Diskon}$$
  3. **Laporan Piutang:** Daftar invoice yang belum berstatus `Lunas` beserta kontak pelanggan.
  4. **Laporan Sparepart Terlaris & Stok Habis:** Membantu perencanaan belanja ulang ke supplier.
  5. **Export Data:** Kemampuan mengekspor laporan transaksi ke Excel/CSV untuk arsip.

### Modul 7: Dashboard Filament (Home Overview)
* **Widgets Utama:**
  * `StatsOverviewWidget`:
    * Omzet Bulan Ini (dengan perbandingan bulan lalu).
    * Estimasi Laba Kotor Bulan Ini.
    * Jumlah Mobil Masuk Hari Ini.
    * Jumlah Invoice Belum Lunas (Total Piutang).
  * `ChartWidget`: Grafik garis omzet harian dalam 30 hari terakhir.
  * `TableWidget`: Daftar 5 mobil yang sedang dalam proses servis saat ini.
  * `AlertWidget`: Daftar sparepart dengan stok di bawah stok minimum.

---

## 5. Rancangan Basis Data (Database Schema / ERD)

```mermaid
erDiagram
    CUSTOMERS ||--o{ VEHICLES : owns
    CUSTOMERS ||--o{ WORK_ORDERS : requests
    VEHICLES ||--o{ WORK_ORDERS : serviced_in
    WORK_ORDERS ||--o{ WORK_ORDER_SERVICES : contains
    WORK_ORDERS ||--o{ WORK_ORDER_PARTS : contains
    WORK_ORDERS ||--|| INVOICES : billed_as
    INVOICES ||--o{ PAYMENTS : paid_by
    SERVICES ||--o{ WORK_ORDER_SERVICES : references
    SPAREPARTS ||--o{ WORK_ORDER_PARTS : consumed_by
    SPAREPARTS ||--o{ STOCK_MUTATIONS : tracked_by

    CUSTOMERS {
        bigint id PK
        string name
        string phone
        text address
        timestamps created_at
    }

    VEHICLES {
        bigint id PK
        bigint customer_id FK
        string license_plate UK
        string brand
        string model
        string year
        string transmission
        timestamps created_at
    }

    SERVICES {
        bigint id PK
        string code UK
        string name
        decimal standard_price
        timestamps created_at
    }

    SPAREPARTS {
        bigint id PK
        string part_number UK
        string name
        string unit
        integer stock
        integer min_stock
        decimal cost_price
        decimal selling_price
        timestamps created_at
    }

    WORK_ORDERS {
        bigint id PK
        string order_number UK
        bigint customer_id FK
        bigint vehicle_id FK
        integer current_odometer
        text complaint_notes
        string status
        decimal total_services
        decimal total_parts
        decimal discount
        decimal grand_total
        timestamps created_at
    }

    WORK_ORDER_SERVICES {
        bigint id PK
        bigint work_order_id FK
        bigint service_id FK
        string service_name
        decimal price
    }

    WORK_ORDER_PARTS {
        bigint id PK
        bigint work_order_id FK
        bigint sparepart_id FK
        string part_name
        integer qty
        decimal cost_price
        decimal selling_price
        decimal subtotal
    }

    INVOICES {
        bigint id PK
        string invoice_number UK
        bigint work_order_id FK
        date invoice_date
        date due_date
        decimal grand_total
        decimal paid_amount
        string payment_status
        timestamps created_at
    }

    PAYMENTS {
        bigint id PK
        bigint invoice_id FK
        date payment_date
        decimal amount
        string method
        string reference_number
        timestamps created_at
    }

    STOCK_MUTATIONS {
        bigint id PK
        bigint sparepart_id FK
        string type
        integer qty
        integer balance_after
        string reference
        timestamps created_at
    }
```

---

## 6. Arsitektur Teknis & Fitur Khusus Filament

### 6.1 Stack Teknologi
* **Backend:** PHP 8.2+ / Laravel 11.x
* **Admin Dashboard:** Filament v3.x (TALL Stack - Tailwind CSS, Alpine.js, Laravel, Livewire)
* **Database:** MySQL 8.0 / PostgreSQL
* **PDF Generator:** `barryvdh/laravel-dompdf` atau Spatie Laravel-PDF (Blink/Chromium)
* **Export:** `maatwebsite/excel` atau Filament Actions Export native

### 6.2 Implementasi Fitur Filament v3

1. **Relation Managers & Repeaters:**
   * Di dalam `WorkOrderResource`, menggunakan `Forms\Components\Repeater` untuk menambah jasa dan sparepart secara dinamis.
   * Menggunakan reactive field (`->live()`) agar saat memilih sparepart, harga satuan langsung terisi dan subtotal langsung terkalkulasi tanpa reload halaman.

2. **Otomatisasi Stok (Lifecycle Hooks):**
   * Menggunakan model event (`created`, `updated`, `deleted`) atau Filament Form hook (`afterSave()`) pada `WorkOrderPart` untuk mengurangi stok di tabel `spareparts` dan mencatat audit log di `stock_mutations`.

3. **Custom Actions (Tombol Cepat):**
   * **Action "Cetak PDF"**: Menghasilkan dokumen invoice resmi berukuran A4/A5 dengan preview instan.
   * **Action "Bayar Cepat"**: Modal pop-up Filament untuk mencatat pelunasan invoice tanpa harus pindah ke halaman lain.
   * **Action "Hubungi Pelanggan"**: Membuka tautan WhatsApp Web dengan pesan templated status servis selesai.

4. **Kenyamanan Input Data Kasir (Filament UX):**
   * Auto-complete / Searchable select untuk Nomor Polisi (bisa ketik plat nomor, data pemilik langsung muncul).
   * Shortcut keyboard untuk navigasi form (Tab index yang terstruktur).

---

## 7. Rencana Roadmap Pelaksanaan (Phased Implementation)

| Fase | Durasi | Milestone / Output |
| :--- | :--- | :--- |
| **Fase 1: Setup & Master Data** | Minggu 1 | - Setup project Laravel 11 + Filament v3.<br>- Migrasi database (Customer, Vehicle, Service, Sparepart).<br>- Resource CRUD lengkap dengan pencarian plat nomor. |
| **Fase 2: Core Work Order & Stok** | Minggu 2 | - Form Work Order dengan Repeater Jasa & Sparepart.<br>- Auto-kalkulasi harga live.<br>- Logika mutasi pengurangan stok otomatis. |
| **Fase 3: Kasir, Pembayaran & Invoice** | Minggu 3 | - Pembuatan Invoice otomatis dari Work Order.<br>- Manajemen status pembayaran (Lunas, DP, Piutang).<br>- Template cetak invoice PDF & struk thermal. |
| **Fase 4: Pembukuan & Dashboard Widget** | Minggu 4 | - Widget statistik omzet harian/bulanan.<br>- Perhitungan laba kotor sparepart + jasa.<br>- Filter laporan dan export data ke Excel.<br>- Testing dan deployment ke production. |

---

## 8. Pertimbangan Khusus Operasional Bengkel
1. **Garansi Servis:** Pada invoice, sertakan klausul garansi servis (misal: "Garansi servis 1 minggu / 1.000 KM mana yang tercapai lebih dulu").
2. **Kenaikan Harga Part:** Simpan `cost_price` (harga modal) pada pivot tabel transaksi pemakaian part, sehingga fluktuasi harga modal di masa depan tidak merusak riwayat laba rugi transaksi masa lalu.
3. **Pencatatan Odometer (KM):** Odometer wajib dicatat setiap kali mobil masuk untuk memantau interval servis berkala (ganti oli tiap 5.000 KM / 10.000 KM).
