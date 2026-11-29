# Panduan Langkah Kerja & Kumpulan Prompt Pengembangan Menuju Production
## Web Dashboard Pembukuan Bengkel Mobil (Laravel 11 & Filament v3)

Dokumen ini disusun sebagai panduan langkah demi langkah (*step-by-step*) yang dapat Anda jalankan secara berurutan. Setiap tahap dilengkapi dengan **Perintah/Langkah Teknis** dan **Prompt Siap Pakai (Copy-Paste)** untuk diberikan kepada AI asisten saat proses *coding*.

---

## Daftar Tahapan (Roadmap Overview)

1. [Fase 0: Inisialisasi Project & Konfigurasi Lingkungan](#fase-0-inisialisasi-project--konfigurasi-lingkungan)
2. [Fase 1: Desain Database, Migration, & Model Eloquent](#fase-1-desain-database-migration--model-eloquent)
3. [Fase 2: Pembuatan Master Data Resource Filament](#fase-2-pembuatan-master-data-resource-filament)
4. [Fase 3: Core Transaksi Servis (Work Order) & Mutasi Stok](#fase-3-core-transaksi-servis-work-order--mutasi-stok)
5. [Fase 4: Modul Invoicing, Kasir, & Cetak Nota/PDF](#fase-4-modul-invoicing-kasir--cetak-notapdf)
6. [Fase 5: Dashboard Analytics, Widgets, & Laporan Pembukuan](#fase-5-dashboard-analytics-widgets--laporan-pembukuan)
7. [Fase 6: Pengujian Akurasi Finansial & Seeder Data Uji](#fase-6-pengujian-akurasi-finansial--seeder-data-uji)
8. [Fase 7: Hardening, Optimasi, & Deployment ke Production](#fase-7-hardening-optimasi--deployment-ke-production)

---

## Fase 0: Inisialisasi Project & Konfigurasi Lingkungan

### 🛠️ Langkah Teknis:
1. Pastikan terinstal PHP >= 8.2, Composer, dan Node.js.
2. Buat database baru di MySQL/PostgreSQL (misal: `bengkel_ku_db`).
3. Install Laravel 11 dan package Filament v3.

### 📋 Prompt Siap Pakai:
```text
Halo, saya ingin menginisialisasi project Laravel 11 untuk aplikasi web dashboard pembukuan bengkel mobil berbasis Filament v3 sesuai dengan PRD_Bengkel_Mobil_Filament.md.

Tolong berikan panduan dan perintah terminal untuk:
1. Membuat project Laravel 11 di folder kerja ini.
2. Konfigurasi file .env untuk koneksi database MySQL (DB_DATABASE=bengkel_ku_db).
3. Instalasi Filament v3 Admin Panel:
   composer require filament/filament:"^3.2" -W
   php artisan filament:install --panels
4. Pembuatan akun Super Admin awal menggunakan perintah `php artisan make:filament-user`.
```

---

## Fase 1: Desain Database, Migration, & Model Eloquent

### 🛠️ Langkah Teknis:
1. Buat migration untuk seluruh tabel sesuai ERD di PRD:
   - `customers` & `vehicles`
   - `services` & `spareparts`
   - `work_orders`, `work_order_services`, `work_order_parts`
   - `invoices`, `payments`, `stock_mutations`
2. Konfigurasikan model Eloquent beserta `$fillable`, `$casts`, dan relasinya (`hasMany`, `belongsTo`, `hasOne`).

### 📋 Prompt Siap Pakai:
```text
Berdasarkan ERD pada PRD_Bengkel_Mobil_Filament.md, buatkan seluruh file migration Laravel dan Model Eloquent yang saling terhubung:

1. Migrations:
   - customers (id, name, phone, address, notes, timestamps)
   - vehicles (id, customer_id, license_plate [unique, index], brand, model, year, transmission, timestamps)
   - services (id, code [unique], name, standard_price, timestamps)
   - spareparts (id, part_number, name, unit, stock, min_stock, cost_price, selling_price, timestamps)
   - work_orders (id, order_number [unique], customer_id, vehicle_id, current_odometer, complaint_notes, status, total_services, total_parts, discount, grand_total, timestamps)
   - work_order_services (id, work_order_id, service_id [nullable], service_name, price, timestamps)
   - work_order_parts (id, work_order_id, sparepart_id, part_name, qty, cost_price, selling_price, subtotal, timestamps)
   - invoices (id, invoice_number [unique], work_order_id, invoice_date, due_date, grand_total, paid_amount, payment_status, timestamps)
   - payments (id, invoice_id, payment_date, amount, method, reference_number, timestamps)
   - stock_mutations (id, sparepart_id, type [in/out/adjustment], qty, balance_after, reference, timestamps)

2. Model Eloquent lengkap dengan relasi, casting harga ke decimal/integer, dan relasi cascading.
Pastikan kode migration rapi dan jalankan 'php artisan migrate'.
```

---

## Fase 2: Pembuatan Master Data Resource Filament

### 🛠️ Langkah Teknis:
1. Generate Filament Resources untuk entitas master:
   - `CustomerResource` (dengan Relation Manager ke `VehicleResource`)
   - `VehicleResource` (dilengkapi pencarian cepat plat nomor)
   - `ServiceResource` (katalog harga jasa)
   - `SparepartResource` (katalog suku cadang + badge peringatan stok minim)

### 📋 Prompt Siap Pakai:
```text
Tolong buatkan 4 Filament Resource untuk Master Data bengkel:
1. CustomerResource:
   - Form: Name, Phone (validasi format nomor), Address, Notes.
   - Table: Kolom nama, no telp (clickable tel/wa), jumlah kendaraan yang dimiliki.
   - RelationManager: Tabel kendaraan milik pelanggan di halaman edit pelanggan.
2. VehicleResource:
   - Form: Pilih Customer (searchable select), Plat Nomor (uppercase otomatis), Merk, Model, Tahun, Transmisi.
   - Table: Plat nomor (bold/badge), Pemilik, Merk/Tipe. Dilengkapi filter berdasarkan merk.
3. ServiceResource:
   - Form: Kode Jasa, Nama Jasa, Biaya Standar (format mata uang Rupiah).
   - Table: Daftar jasa dengan fitur search & sorting.
4. SparepartResource:
   - Form: Part Number, Nama Part, Satuan, Stok Awal, Stok Minimum, Harga Modal (cost_price), Harga Jual (selling_price).
   - Table: Tampilkan stok saat ini dengan indikator visual (badge merah jika stok <= min_stock). Filter stok menipis.
```

---

## Fase 3: Core Transaksi Servis (Work Order) & Mutasi Stok

### 🛠️ Langkah Teknis:
1. Buat `WorkOrderResource`.
2. Gunakan `Forms\Components\Repeater` untuk pemilihan Jasa dan Sparepart.
3. Terapkan reaksi live (`->live()`) untuk auto-fill harga dan perhitungan otomatis total.
4. Pasang observer atau Filament hook untuk memotong stok sparepart secara otomatis dan mencatatnya ke `stock_mutations`.

### 📋 Prompt Siap Pakai:
```text
Buatkan `WorkOrderResource` pada Filament v3 sebagai inti transaksi bengkel mobil:

Kebutuhan Form:
1. Section Kendaraan & Pelanggan:
   - Select Plat Nomor (Searchable). Ketika plat nomor dipilih, otomatis isi info Pemilik (Customer) dan riwayat kilometer terakhir.
   - Field Odometer Saat Masuk (KM) - wajib diisi.
   - Field Catatan Keluhan Pelanggan.
   - Status: Draft, Dalam Pengerjaan, Menunggu Sparepart, Selesai, Dibatalkan.
2. Section Jasa Servis (Repeater):
   - Dropdown pilih Service (Master Jasa).
   - Harga Jasa (otomatis terisi dari master, tetapi bisa diedit jika ada negosiasi).
3. Section Sparepart yang Digunakan (Repeater):
   - Dropdown pilih Sparepart (tampilkan nama part & stok tersisa).
   - Field Qty (validasi tidak boleh melebihi stok yang tersedia).
   - Harga Satuan (otomatis ambil harga jual master part).
   - Subtotal part terhitung live.
4. Section Ringkasan Biaya:
   - Total Jasa + Total Sparepart = Subtotal (Otomatis live).
   - Diskon (Nominal).
   - Grand Total (Subtotal - Diskon).

Kebutuhan Logika Stok:
- Tuliskan logic (bisa via Model Observer atau Filament hook `afterSave`) agar saat WorkOrder disimpan dengan status aktif/selesai, stok sparepart yang dipakai berkurang otomatis dan tercatat pada tabel `stock_mutations`.
```

---

## Fase 4: Modul Invoicing, Kasir, & Cetak Nota/PDF

### 🛠️ Langkah Teknis:
1. Hubungkan `WorkOrder` yang telah selesai ke pembuatan `Invoice`.
2. Sediakan modal pencatatan pembayaran (Cash, Transfer, QRIS).
3. Integrasikan template cetak PDF (A4/A5) dan cetak struk kasir thermal (58mm/80mm).
4. Tambahkan tombol "Kirim via WhatsApp" langsung dari tabel Invoice.

### 📋 Prompt Siap Pakai:
```text
Implementasikan modul Invoicing dan Kasir pada aplikasi bengkel ini:

1. Invoice Generation:
   - Buatkan tombol Action "Terbitkan Invoice" pada WorkOrder yang sudah selesai.
   - Nomor Invoice terbuat otomatis dengan format: INV/YYYYMM/XXXX.
2. Pencatatan Pembayaran (Payment Modal):
   - Admin bisa mencatat pembayaran langsung dari tabel Invoice melalui Filament Action (Modal slide-over / popup).
   - Pilihan metode: Tunai, Transfer Bank, QRIS.
   - Hitung otomatis kembalian jika pembayaran tunai lebih dari tagihan.
   - Update otomatis status pembayaran: 'Lunas', 'DP / Belum Lunas', atau 'Unpaid'.
3. Fitur Cetak Invoice:
   - Buat Action "Cetak Invoice PDF" menggunakan library PDF (misal `barryvdh/laravel-dompdf`).
   - Tampilan nota/invoice profesional: Logo bengkel, No. Polisi, Pemilik, KM mobil, rincian pengerjaan jasa, rincian part baru, grand total, status lunas, dan teks klausul garansi servis.
   - Siapkan juga opsi tombol "Cetak Struk Thermal" (tampilan minimalis 58mm/80mm untuk printer kasir).
4. Tombol WhatsApp:
   - Action tombol yang mengarahkan ke link wa.me/{phone} dengan teks ringkasan rincian servis dan ucapan terima kasih.
```

---

## Fase 5: Dashboard Analytics, Widgets, & Laporan Pembukuan

### 🛠️ Langkah Teknis:
1. Buat widget ringkasan statistik pada halaman utama Dashboard Filament.
2. Buat widget grafik omzet bulanan.
3. Buat halaman khusus laporan pembukuan (Laba Kotor, Arus Kas Masuk, Piutang Belum Tertagih).
4. Sediakan fitur export laporan ke file Excel/CSV.

### 📋 Prompt Siap Pakai:
```text
Buatkan widget Dashboard dan Halaman Laporan Pembukuan pada Filament v3:

1. Dashboard Widgets (App/Filament/Widgets):
   - StatsOverviewWidget:
     * Omzet Bulan Ini (Rp) & perbandingan % dengan bulan lalu.
     * Estimasi Laba Kotor Bulan Ini (Total Jasa + (Harga Jual Part - Modal Part)).
     * Total Tagihan Piutang (Invoice belum lunas).
     * Unit Masuk Hari Ini (Jumlah mobil yang sedang diservis).
   - ChartWidget:
     * Grafik tren pendapatan harian dalam 30 hari terakhir.
   - LatestWorkOrdersWidget:
     * Tabel 5 mobil yang saat ini berstatus 'Dalam Pengerjaan'.
   - LowStockAlertWidget:
     * Tabel sparepart yang stoknya menipis (di bawah min_stock).

2. Halaman Laporan (Custom Filament Page):
   - Filter rentang tanggal (Date Range Picker).
   - Ringkasan pendapatan jasa vs pendapatan sparepart.
   - Rekap piutang pelanggan beserta nomor WhatsApp untuk follow-up tagihan.
   - Tombol Export Excel / CSV untuk laporan keuangan bulanan.
```

---

## Fase 6: Pengujian Akurasi Finansial & Seeder Data Uji

### 🛠️ Langkah Teknis:
1. Buat Database Seeder dengan data realistis mobil di Indonesia (Avanza, Innova, Brio, Xpander).
2. Uji alur kalkulasi pembukuan (apakah diskon memotong laba dengan benar, apakah mutasi stok tidak minus).

### 📋 Prompt Siap Pakai:
```text
Buatkan file DatabaseSeeder lengkap untuk pengujian sistem bengkel:
1. Buat akun Super Admin default (email: admin@bengkel.com, password: password).
2. Seed 10 data Pelanggan Indonesia beserta nomor WhatsApp aktif format 628xxx.
3. Seed 15 data Mobil populer (Avanza, Innova Reborn, Honda Brio, Pajero Sport, dll).
4. Seed 20 data Sparepart (Oli Shell, TMO, Kampas Rem Bendix, Filter Oli Denso, Busi NGK) lengkap dengan harga beli modal dan harga jual wajar.
5. Seed 10 data Jasa Servis (Tune Up, Ganti Oli, Kuras Minyak Rem, Spooring Balancing, Overhaul Rem).
6. Seed beberapa transaksi simulasi (sudah lunas, belum lunas, dan sedang dikerjakan) untuk memastikan dashboard widget langsung terisi visual grafiknya.
```

---

## Fase 7: Hardening, Optimasi, & Deployment ke Production

### 🛠️ Langkah Teknis:
1. Konfigurasi keamanan production (HTTPS, CSRF, Session Cookie secure, limit login attempts).
2. Jalankan perintah optimasi cache bawaan Laravel & Filament.
3. Setup backup otomatis database dan file invoice.
4. Panduan konfigurasi web server (Nginx / Apache / cPanel).

### 📋 Prompt Siap Pakai:
```text
Aplikasi web bengkel mobil ini sudah siap dideploy ke server production. 
Tolong berikan panduan deployment lengkap dan checklist verifikasi:

1. Konfigurasi Environment Production (.env):
   - APP_ENV=production, APP_DEBUG=false.
   - Setup APP_URL dengan domain/subdomain HTTPS.
2. Perintah Optimasi & Cache:
   - php artisan optimize
   - php artisan config:cache
   - php artisan route:cache
   - php artisan view:cache
   - php artisan filament:optimize / filament:cache-components
3. Konfigurasi Nginx Server Block untuk Laravel 11.
4. Setup otomatisasi backup database harian (menggunakan package spatie/laravel-backup atau script cron job mysqldump).
5. Konfigurasi queue & scheduler (CRON job: * * * * * php /path-to-project/artisan schedule:run >> /dev/null 2>&1).
```

---

## Tips Eksekusi Cepat (Best Practices)
* **Eksekusi Bertahap:** Jalankan prompt dari Fase 0 hingga Fase 7 secara berurutan. Jangan lompat ke fase invoice sebelum fase database dan master data selesai diuji.
* **Uji Kasus Ekstrem:** Coba skenario seperti sparepart stok 0, servis dibatalkan saat pengerjaan berlangsung, dan pelanggan membayar dengan nominal pas/kurang/lebih.
* **Gunakan Git:** Buat commit Git pada setiap akhir fase (misal: `git commit -m "feat: complete phase 2 master resources"`), sehingga jika ada kendala, Anda dapat melakukan rollback dengan aman.
