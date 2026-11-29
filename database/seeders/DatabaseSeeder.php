<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\WorkOrderStatus;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\StockMutation;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic Indonesian automotive data.
     */
    public function run(): void
    {
        // 0. Disable foreign key checks & clear existing data for clean demo
        Schema::disableForeignKeyConstraints();
        Payment::truncate();
        Invoice::truncate();
        StockMutation::truncate();
        WorkOrderPart::truncate();
        WorkOrderService::truncate();
        WorkOrder::truncate();
        Vehicle::truncate();
        Customer::truncate();
        Sparepart::truncate();
        Service::truncate();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Super Admin Default
        User::create([
            'name' => 'Super Admin Bengkel',
            'email' => 'admin@bengkel.com',
            'password' => bcrypt('password'),
        ]);

        // 2. 10 Data Pelanggan Indonesia
        $customerData = [
            ['name' => 'Budi Santoso', 'phone' => '081234567891', 'address' => 'Jl. Melati No. 12, Kebayoran Baru, Jakarta Selatan', 'notes' => 'Pelanggan setia sejak 2021'],
            ['name' => 'Hendra Wijaya', 'phone' => '081398765432', 'address' => 'Jl. Gatot Subroto No. 45, Bandung', 'notes' => 'Preferensi oli full sintetis'],
            ['name' => 'Siti Rahmawati', 'phone' => '085712345678', 'address' => 'Jl. Diponegoro No. 8, Surabaya', 'notes' => 'Pemberitahuan servis via WA'],
            ['name' => 'Dian Pratama', 'phone' => '082123456789', 'address' => 'Jl. Pemuda No. 101, Semarang', 'notes' => 'Mobil operasional kantor'],
            ['name' => 'Agus Setiawan', 'phone' => '087812345670', 'address' => 'Jl. Sudirman No. 23, Medan', 'notes' => 'Rutin servis 5.000 KM'],
            ['name' => 'Rian Hidayat', 'phone' => '081287654321', 'address' => 'Jl. Pahlawan No. 56, Bekasi', 'notes' => 'Pelanggan keluarga'],
            ['name' => 'Dewi Lestari', 'phone' => '085698765432', 'address' => 'Jl. Malioboro No. 34, Yogyakarta', 'notes' => 'Mobil harian antar jemput anak'],
            ['name' => 'Eko Prasetyo', 'phone' => '081311223344', 'address' => 'Jl. Ahmad Yani No. 78, Tangerang', 'notes' => 'Langganan armada rental'],
            ['name' => 'Bambang Pamungkas', 'phone' => '082233445566', 'address' => 'Jl. Veteran No. 90, Malang', 'notes' => 'Kolektor mobil'],
            ['name' => 'Irfan Bachdim', 'phone' => '081955667788', 'address' => 'Jl. Sunset Road No. 12, Denpasar, Bali', 'notes' => 'Rutin cek kaki-kaki'],
        ];

        $customers = [];
        foreach ($customerData as $data) {
            $customers[] = Customer::create($data);
        }

        // 3. 15 Data Mobil Populer di Indonesia
        $vehicleData = [
            ['customer_id' => $customers[0]->id, 'license_plate' => 'B 1423 PQL', 'brand' => 'Toyota', 'model' => 'Avanza 1.3 G M/T', 'year' => '2019', 'transmission' => 'Manual'],
            ['customer_id' => $customers[0]->id, 'license_plate' => 'B 2189 TKS', 'brand' => 'Toyota', 'model' => 'Innova Reborn 2.4 V Diesel A/T', 'year' => '2021', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[1]->id, 'license_plate' => 'D 1845 AFZ', 'brand' => 'Honda', 'model' => 'Brio Satya 1.2 E CVT', 'year' => '2022', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[1]->id, 'license_plate' => 'D 2456 BCD', 'brand' => 'Mitsubishi', 'model' => 'Xpander Ultimate A/T', 'year' => '2020', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[2]->id, 'license_plate' => 'L 1102 SS', 'brand' => 'Toyota', 'model' => 'Fortuner 2.4 VRZ A/T', 'year' => '2021', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[2]->id, 'license_plate' => 'L 1948 WZ', 'brand' => 'Honda', 'model' => 'HR-V 1.5 SE CVT', 'year' => '2023', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[3]->id, 'license_plate' => 'H 8821 CQ', 'brand' => 'Daihatsu', 'model' => 'Sigra 1.2 R Deluxe M/T', 'year' => '2020', 'transmission' => 'Manual'],
            ['customer_id' => $customers[3]->id, 'license_plate' => 'H 9012 DP', 'brand' => 'Suzuki', 'model' => 'All New Ertiga GL M/T', 'year' => '2019', 'transmission' => 'Manual'],
            ['customer_id' => $customers[4]->id, 'license_plate' => 'BK 1542 TX', 'brand' => 'Toyota', 'model' => 'Rush 1.5 S TRD Sportivo A/T', 'year' => '2020', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[4]->id, 'license_plate' => 'BK 1209 XY', 'brand' => 'Honda', 'model' => 'CR-V 1.5 Turbo Prestige', 'year' => '2021', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[5]->id, 'license_plate' => 'B 1988 KLR', 'brand' => 'Daihatsu', 'model' => 'All New Terios R A/T', 'year' => '2022', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[6]->id, 'license_plate' => 'AB 1432 MN', 'brand' => 'Nissan', 'model' => 'Grand Livina 1.5 SV M/T', 'year' => '2016', 'transmission' => 'Manual'],
            ['customer_id' => $customers[7]->id, 'license_plate' => 'B 2341 TRP', 'brand' => 'Toyota', 'model' => 'Calya 1.2 G A/T', 'year' => '2022', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[8]->id, 'license_plate' => 'N 1678 KL', 'brand' => 'Toyota', 'model' => 'Yaris 1.5 GR Sport CVT', 'year' => '2023', 'transmission' => 'Otomatis'],
            ['customer_id' => $customers[9]->id, 'license_plate' => 'DK 1888 BP', 'brand' => 'Mitsubishi', 'model' => 'Pajero Sport Dakar 4x2 A/T', 'year' => '2022', 'transmission' => 'Otomatis'],
        ];

        $vehicles = [];
        foreach ($vehicleData as $v) {
            $vehicles[] = Vehicle::create($v);
        }

        // 4. 20 Data Sparepart Populer (termasuk 2 item stok menipis untuk alert widget)
        $sparepartData = [
            ['part_number' => 'PRT-001', 'name' => 'Oli Mesin Shell Helix HX6 10W-40 (4L)', 'unit' => 'galon', 'cost_price' => 260000, 'selling_price' => 340000, 'stock' => 25, 'min_stock' => 5],
            ['part_number' => 'PRT-002', 'name' => 'Oli Mesin TMO 5W-30 Full Synthetic (4L)', 'unit' => 'galon', 'cost_price' => 320000, 'selling_price' => 420000, 'stock' => 20, 'min_stock' => 5],
            ['part_number' => 'PRT-003', 'name' => 'Oli Mesin Pertamina Fastron Gold 5W-30 (4L)', 'unit' => 'galon', 'cost_price' => 340000, 'selling_price' => 440000, 'stock' => 15, 'min_stock' => 4],
            ['part_number' => 'PRT-004', 'name' => 'Oli Mesin Idemitsu 0W-20 Eco Full Synthetic (4L)', 'unit' => 'galon', 'cost_price' => 310000, 'selling_price' => 410000, 'stock' => 18, 'min_stock' => 4],
            ['part_number' => 'PRT-005', 'name' => 'Oli Mesin Castrol Magnatec 10W-40 (4L)', 'unit' => 'galon', 'cost_price' => 280000, 'selling_price' => 360000, 'stock' => 12, 'min_stock' => 4],
            ['part_number' => 'PRT-006', 'name' => 'Filter Oli Denso Avanza / Xenia / Rush', 'unit' => 'pcs', 'cost_price' => 25000, 'selling_price' => 45000, 'stock' => 40, 'min_stock' => 10],
            ['part_number' => 'PRT-007', 'name' => 'Filter Oli Denso Innova / Fortuner / Hilux', 'unit' => 'pcs', 'cost_price' => 35000, 'selling_price' => 60000, 'stock' => 30, 'min_stock' => 8],
            ['part_number' => 'PRT-008', 'name' => 'Filter Oli Original Honda Brio / Mobilio / HR-V', 'unit' => 'pcs', 'cost_price' => 30000, 'selling_price' => 55000, 'stock' => 35, 'min_stock' => 8],
            ['part_number' => 'PRT-009', 'name' => 'Filter Udara Sakura Avanza / Xenia', 'unit' => 'pcs', 'cost_price' => 55000, 'selling_price' => 90000, 'stock' => 15, 'min_stock' => 5],
            ['part_number' => 'PRT-010', 'name' => 'Filter Udara Sakura Innova Reborn', 'unit' => 'pcs', 'cost_price' => 75000, 'selling_price' => 125000, 'stock' => 12, 'min_stock' => 4],
            ['part_number' => 'PRT-011', 'name' => 'Filter AC Kabin Carbon Avanza / Innova', 'unit' => 'pcs', 'cost_price' => 40000, 'selling_price' => 75000, 'stock' => 20, 'min_stock' => 5],
            ['part_number' => 'PRT-012', 'name' => 'Kampas Rem Depan Bendix Avanza / Xenia', 'unit' => 'set', 'cost_price' => 220000, 'selling_price' => 330000, 'stock' => 8, 'min_stock' => 3],
            ['part_number' => 'PRT-013', 'name' => 'Kampas Rem Depan Bendix Innova Reborn', 'unit' => 'set', 'cost_price' => 280000, 'selling_price' => 420000, 'stock' => 7, 'min_stock' => 3],
            ['part_number' => 'PRT-014', 'name' => 'Kampas Rem Depan Bendix Honda Brio', 'unit' => 'set', 'cost_price' => 210000, 'selling_price' => 310000, 'stock' => 6, 'min_stock' => 3],
            ['part_number' => 'PRT-015', 'name' => 'Minyak Rem Prestone DOT 4 (300ml)', 'unit' => 'botol', 'cost_price' => 25000, 'selling_price' => 45000, 'stock' => 30, 'min_stock' => 6],
            ['part_number' => 'PRT-016', 'name' => 'Busi NGK Iridium BKR6EIX (Set 4 Pcs)', 'unit' => 'set', 'cost_price' => 240000, 'selling_price' => 380000, 'stock' => 10, 'min_stock' => 3],
            ['part_number' => 'PRT-017', 'name' => 'Air Radiator Megacools Super Coolant 5L', 'unit' => 'galon', 'cost_price' => 45000, 'selling_price' => 80000, 'stock' => 14, 'min_stock' => 4],
            ['part_number' => 'PRT-018', 'name' => 'Brake & Parts Cleaner Wurth (500ml)', 'unit' => 'kaleng', 'cost_price' => 35000, 'selling_price' => 65000, 'stock' => 25, 'min_stock' => 5],
            // Low stock items (stock <= min_stock)
            ['part_number' => 'PRT-019', 'name' => 'Aki GS Astra Maintenance Free 46B24L', 'unit' => 'pcs', 'cost_price' => 680000, 'selling_price' => 890000, 'stock' => 2, 'min_stock' => 3],
            ['part_number' => 'PRT-020', 'name' => 'Wiper Blade Bosch Clear Advantage 14"+24"', 'unit' => 'set', 'cost_price' => 95000, 'selling_price' => 160000, 'stock' => 1, 'min_stock' => 3],
        ];

        $spareparts = [];
        foreach ($sparepartData as $part) {
            $spareparts[] = Sparepart::create($part);
        }

        // 5. 10 Data Jasa Servis Populer
        $serviceData = [
            ['code' => 'SRV-001', 'name' => 'Ganti Oli Mesin & Filter Oli', 'standard_price' => 50000],
            ['code' => 'SRV-002', 'name' => 'Tune Up Mesin 4 Silinder', 'standard_price' => 250000],
            ['code' => 'SRV-003', 'name' => 'Overhaul & Servis Rem 4 Roda', 'standard_price' => 180000],
            ['code' => 'SRV-004', 'name' => 'Kuras Minyak Rem Mesin Flushing', 'standard_price' => 120000],
            ['code' => 'SRV-005', 'name' => 'Spooring 3D & Balancing 4 Roda', 'standard_price' => 200000],
            ['code' => 'SRV-006', 'name' => 'Kuras Radiator & Flushing Coolant', 'standard_price' => 100000],
            ['code' => 'SRV-007', 'name' => 'Pembersihan Throttle Body & Carbon Clean', 'standard_price' => 175000],
            ['code' => 'SRV-008', 'name' => 'General Check Up 50 Titik Keselamatan', 'standard_price' => 100000],
            ['code' => 'SRV-009', 'name' => 'Kuras Oli Transmisi Matic', 'standard_price' => 150000],
            ['code' => 'SRV-010', 'name' => 'Servis AC Ringan & Pembersihan Blower', 'standard_price' => 150000],
        ];

        $services = [];
        foreach ($serviceData as $s) {
            $services[] = Service::create($s);
        }

        // 6. Transaksi Simulasi Realistis (Lintas 25 Hari Terakhir)
        $now = Carbon::now();

        $transactions = [
            // Transaksi 1: 22 hari lalu (Avanza - Lunas Transfer BCA)
            [
                'days_ago' => 22,
                'vehicle_idx' => 0,
                'odometer' => 45200,
                'complaint' => 'Servis berkala 45.000 KM, tarikan agak berat.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[0, 50000], [1, 250000]], // 300k
                'parts' => [[0, 1, 260000, 340000], [5, 1, 25000, 45000]], // 385k
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => PaymentStatus::Paid,
                'payments' => [['amount' => 685000, 'method' => PaymentMethod::Transfer, 'ref' => 'BCA-TRF-90214']],
            ],
            // Transaksi 2: 18 hari lalu (Brio - Lunas QRIS, Diskon 10%)
            [
                'days_ago' => 18,
                'vehicle_idx' => 2,
                'odometer' => 28500,
                'complaint' => 'Ganti oli berkala dan rem depan bunyi berdecit saat macet.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[0, 50000], [2, 180000]], // 230k
                'parts' => [[3, 1, 310000, 410000], [7, 1, 30000, 55000], [14, 1, 25000, 45000]], // 510k -> Subtotal 740k
                'discount_type' => 'percent',
                'discount_rate' => 10, // Diskon 10% (74k) -> Grand Total 666k
                'payment_status' => PaymentStatus::Paid,
                'payments' => [['amount' => 666000, 'method' => PaymentMethod::Qris, 'ref' => 'QRIS-GOPAY-88219']],
            ],
            // Transaksi 3: 15 hari lalu (Innova Reborn - Lunas Transfer Mandiri, Diskon Promo Rp 55.000)
            [
                'days_ago' => 15,
                'vehicle_idx' => 1,
                'odometer' => 62100,
                'complaint' => 'Servis besar 60.000 KM, spooring balancing karena stir agak lari ke kiri.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[0, 50000], [1, 250000], [4, 200000]], // 500k
                'parts' => [[1, 1, 320000, 420000], [6, 1, 35000, 60000], [9, 1, 75000, 125000]], // 605k -> Subtotal 1.105k
                'discount_type' => 'fixed',
                'discount_rate' => 55000, // Grand Total 1.050.000
                'payment_status' => PaymentStatus::Paid,
                'payments' => [['amount' => 1050000, 'method' => PaymentMethod::Transfer, 'ref' => 'MANDIRI-TRF-11029']],
            ],
            // Transaksi 4: 11 hari lalu (Sigra - Lunas Tunai)
            [
                'days_ago' => 11,
                'vehicle_idx' => 6,
                'odometer' => 51000,
                'complaint' => 'Rem bunyi keras dan getar saat ngerem dari kecepatan tinggi.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[0, 50000], [2, 180000]], // 230k
                'parts' => [[0, 1, 260000, 340000], [5, 1, 25000, 45000], [11, 1, 220000, 330000]], // 715k -> Grand Total 945k
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => PaymentStatus::Paid,
                'payments' => [['amount' => 945000, 'method' => PaymentMethod::Cash, 'ref' => 'CASH-KSR-004']],
            ],
            // Transaksi 5: 7 hari lalu (Rush - Lunas Transfer)
            [
                'days_ago' => 7,
                'vehicle_idx' => 8,
                'odometer' => 48900,
                'complaint' => 'Mesin sering knocking (ngelitik), air radiator keruh kecoklatan.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[1, 250000], [5, 100000]], // 350k
                'parts' => [[15, 1, 240000, 380000], [16, 1, 45000, 80000]], // 460k -> Grand Total 810k
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => PaymentStatus::Paid,
                'payments' => [['amount' => 810000, 'method' => PaymentMethod::Transfer, 'ref' => 'BCA-TRF-77412']],
            ],
            // Transaksi 6: 4 hari lalu (Terios - Cicilan / Sebagian / Piutang)
            [
                'days_ago' => 4,
                'vehicle_idx' => 10,
                'odometer' => 39400,
                'complaint' => 'Mobil mogok di rumah, starter tidak mau ngangkat (aki drop).',
                'status' => WorkOrderStatus::Completed,
                'services' => [[7, 100000]], // 100k
                'parts' => [[18, 1, 680000, 890000]], // 890k -> Subtotal 990k
                'discount_type' => 'percent',
                'discount_rate' => 5, // Diskon 5% (49.500) -> Grand Total 940.500
                'payment_status' => PaymentStatus::Partial,
                // Pembayaran DP 500.000, sisa piutang 440.500
                'payments' => [['amount' => 500000, 'method' => PaymentMethod::Transfer, 'ref' => 'DP-BCA-89102']],
            ],
            // Transaksi 7: 2 hari lalu (Livina - Cicilan / Sebagian / Piutang)
            [
                'days_ago' => 2,
                'vehicle_idx' => 11,
                'odometer' => 88000,
                'complaint' => 'AC kurang dingin di siang hari, hembusan angin bau apek.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[0, 50000], [9, 150000]], // 200k
                'parts' => [[4, 1, 280000, 360000], [10, 1, 40000, 75000]], // 435k -> Grand Total 635.000
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => PaymentStatus::Partial,
                // Pembayaran DP 300.000, sisa piutang 335.000
                'payments' => [['amount' => 300000, 'method' => PaymentMethod::Cash, 'ref' => 'DP-CASH-007']],
            ],
            // Transaksi 8: Kemarin (Calya - Belum Bayar / Bon Tempo Penuh / Piutang)
            [
                'days_ago' => 1,
                'vehicle_idx' => 12,
                'odometer' => 33200,
                'complaint' => 'Servis berkala 30.000 KM, kuras minyak rem.',
                'status' => WorkOrderStatus::Completed,
                'services' => [[0, 50000], [3, 120000]], // 170k
                'parts' => [[2, 1, 340000, 440000], [5, 1, 25000, 45000], [14, 1, 25000, 45000]], // 530k -> Grand Total 700.000
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => PaymentStatus::Unpaid,
                // Belum ada pembayaran, sisa piutang 700.000
                'payments' => [],
            ],
            // Transaksi 9: Hari ini (Yaris - Sedang Dikerjakan di Bengkel)
            [
                'days_ago' => 0,
                'vehicle_idx' => 13,
                'odometer' => 19500,
                'complaint' => 'Tarikan tersendat di RPM rendah, RPM idle tidak stabil naik turun.',
                'status' => WorkOrderStatus::InProgress,
                'services' => [[1, 250000], [6, 175000]], // 425k
                'parts' => [[15, 1, 240000, 380000], [17, 1, 35000, 65000]], // 445k -> Grand Total 870k
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => null, // Belum terbit invoice
                'payments' => [],
            ],
            // Transaksi 10: Hari ini (Pajero Sport - Menunggu Suku Cadang)
            [
                'days_ago' => 0,
                'vehicle_idx' => 14,
                'odometer' => 54100,
                'complaint' => 'Rem belakang bergetar dan ganti oli transmisi matic 50.000 KM.',
                'status' => WorkOrderStatus::WaitingParts,
                'services' => [[2, 180000], [8, 150000]], // 330k
                'parts' => [[14, 1, 25000, 45000]], // 45k -> Grand Total 375k
                'discount_type' => 'fixed',
                'discount_rate' => 0,
                'payment_status' => null, // Belum terbit invoice
                'payments' => [],
            ],
        ];

        $invoiceCounter = 1;
        $orderCounter = 1;

        foreach ($transactions as $t) {
            $date = $now->copy()->subDays($t['days_ago'])->setTime(rand(9, 16), rand(10, 50));
            $vehicle = $vehicles[$t['vehicle_idx']];
            $customer = $vehicle->customer;

            $woNumber = 'WO-'.$date->format('ym').'-'.str_pad((string) $orderCounter++, 4, '0', STR_PAD_LEFT);

            // Buat WorkOrder
            $wo = WorkOrder::create([
                'order_number' => $woNumber,
                'customer_id' => $customer->id,
                'vehicle_id' => $vehicle->id,
                'current_odometer' => $t['odometer'],
                'complaint_notes' => $t['complaint'],
                'status' => $t['status'],
                'discount_type' => $t['discount_type'],
                'discount_rate' => $t['discount_rate'],
                'created_at' => $date,
                'updated_at' => $date,
            ]);

            // Tambahkan Services
            $totalServices = 0;
            foreach ($t['services'] as $svcItem) {
                $serviceObj = $services[$svcItem[0]];
                $price = $svcItem[1];
                WorkOrderService::create([
                    'work_order_id' => $wo->id,
                    'service_id' => $serviceObj->id,
                    'service_name' => $serviceObj->name,
                    'price' => $price,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $totalServices += $price;
            }

            // Tambahkan Parts (memicu WorkOrderPartObserver untuk mutasi stok)
            $totalParts = 0;
            foreach ($t['parts'] as $partItem) {
                $partObj = $spareparts[$partItem[0]];
                $qty = $partItem[1];
                $cost = $partItem[2];
                $selling = $partItem[3];
                $subtotal = $qty * $selling;

                WorkOrderPart::create([
                    'work_order_id' => $wo->id,
                    'sparepart_id' => $partObj->id,
                    'part_name' => $partObj->name,
                    'qty' => $qty,
                    'cost_price' => $cost,
                    'selling_price' => $selling,
                    'subtotal' => $subtotal,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);
                $totalParts += $subtotal;
            }

            // Hitung Grand Total
            $subtotal = $totalServices + $totalParts;
            $discount = $t['discount_type'] === 'percent'
                ? $subtotal * ((float) $t['discount_rate'] / 100)
                : (float) $t['discount_rate'];
            $discount = min($subtotal, max(0, $discount));
            $grandTotal = max(0, $subtotal - $discount);

            $wo->update([
                'total_services' => $totalServices,
                'total_parts' => $totalParts,
                'discount' => $discount,
                'grand_total' => $grandTotal,
            ]);

            // Jika status Selesai, buatkan Invoice & Pembayaran
            if ($t['status'] === WorkOrderStatus::Completed && $t['payment_status'] !== null) {
                $invNumber = 'INV-'.$date->format('ym').'-'.str_pad((string) $invoiceCounter++, 4, '0', STR_PAD_LEFT);

                $invoice = Invoice::create([
                    'invoice_number' => $invNumber,
                    'work_order_id' => $wo->id,
                    'invoice_date' => $date->toDateString(),
                    'due_date' => $date->copy()->addDays(7)->toDateString(),
                    'grand_total' => $grandTotal,
                    'paid_amount' => 0,
                    'payment_status' => PaymentStatus::Unpaid,
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                // Catat pembayaran
                foreach ($t['payments'] as $pay) {
                    Payment::create([
                        'invoice_id' => $invoice->id,
                        'payment_date' => $date->toDateString(),
                        'amount' => $pay['amount'],
                        'method' => $pay['method'],
                        'reference_number' => $pay['ref'],
                        'created_at' => $date,
                        'updated_at' => $date,
                    ]);
                }

                $invoice->recalculatePaymentStatus();
            }
        }
    }
}
