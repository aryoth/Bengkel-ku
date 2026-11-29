<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Enums\WorkOrderStatus;
use App\Filament\Widgets\ActiveWorkOrders;
use App\Filament\Widgets\LowStockAlert;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\WorkshopStatsOverview;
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
use App\Services\FinancialReportService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class SeederAndFinancialAccuracyTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@bengkel.com')->firstOrFail();
    }

    public function test_seeder_populates_expected_master_and_transaction_data(): void
    {
        $this->assertEquals(1, User::count());
        $this->assertEquals(10, Customer::count());
        $this->assertEquals(15, Vehicle::count());
        $this->assertEquals(20, Sparepart::count());
        $this->assertEquals(10, Service::count());
        $this->assertEquals(10, WorkOrder::count());
        $this->assertEquals(8, Invoice::count());
        $this->assertGreaterThanOrEqual(7, Payment::count());
        $this->assertGreaterThanOrEqual(20, StockMutation::count());

        // Verify Super Admin credentials
        $this->assertEquals('admin@bengkel.com', $this->admin->email);
        $this->assertTrue(Hash::check('password', $this->admin->password));
    }

    public function test_financial_service_calculation_accuracy_with_seeded_data(): void
    {
        $service = app(FinancialReportService::class);
        $data = $service->getReportData(now()->subDays(30)->format('Y-m-d'), now()->format('Y-m-d'));

        // Invoices count
        $this->assertEquals(8, $data['invoicesCount']);

        // Verify mathematical integrity: Gross Profit = (Services + (Parts - PartsCost)) - Discount
        $calculatedGrossProfit = ($data['totalServices'] + ($data['totalParts'] - $data['totalPartsCost'])) - $data['totalDiscount'];
        $this->assertEquals($data['grossProfit'], max(0, $calculatedGrossProfit));

        // Total Receivable = Grand Total - Total Paid
        $this->assertEquals($data['totalReceivable'], max(0, $data['grandTotalRevenue'] - $data['totalPaid']));

        // Accounts receivable should be greater than 0 due to partial & unpaid invoices (Terios, Livina, Calya)
        $this->assertGreaterThan(0, $data['totalReceivable']);

        // Check individual invoice status distribution
        $paidInvoices = Invoice::where('payment_status', PaymentStatus::Paid)->count();
        $partialInvoices = Invoice::where('payment_status', PaymentStatus::Partial)->count();
        $unpaidInvoices = Invoice::where('payment_status', PaymentStatus::Unpaid)->count();

        $this->assertEquals(5, $paidInvoices);
        $this->assertEquals(2, $partialInvoices);
        $this->assertEquals(1, $unpaidInvoices);
    }

    public function test_dashboard_widgets_display_seeded_operational_data(): void
    {
        // 1. Stats Overview Widget
        Livewire::actingAs($this->admin)
            ->test(WorkshopStatsOverview::class)
            ->assertSee('Omzet Bulan Ini')
            ->assertSee('Estimasi Laba Kotor')
            ->assertSee('Total Piutang (Bon)');

        // 2. Revenue Chart
        Livewire::actingAs($this->admin)
            ->test(RevenueChart::class)
            ->assertSuccessful();

        // 3. Active Work Orders (Yaris & Pajero Sport in progress today)
        Livewire::actingAs($this->admin)
            ->test(ActiveWorkOrders::class)
            ->assertSee('N 1678 KL')
            ->assertSee('DK 1888 BP');

        // 4. Low Stock Alert (Aki GS Astra & Wiper Blade below minimum stock)
        Livewire::actingAs($this->admin)
            ->test(LowStockAlert::class)
            ->assertSee('Aki GS Astra Maintenance Free 46B24L')
            ->assertSee('Wiper Blade Bosch Clear Advantage');
    }

    public function test_stock_mutation_decrements_and_tracks_balances(): void
    {
        $sparepart = Sparepart::where('part_number', 'PRT-001')->firstOrFail();
        $initialStock = $sparepart->stock;

        // Create a new work order part
        $workOrder = WorkOrder::where('status', WorkOrderStatus::InProgress)->firstOrFail();

        $part = WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'sparepart_id' => $sparepart->id,
            'part_name' => $sparepart->name,
            'qty' => 2,
            'cost_price' => $sparepart->cost_price,
            'selling_price' => $sparepart->selling_price,
            'subtotal' => 2 * $sparepart->selling_price,
        ]);

        $this->assertEquals($initialStock - 2, $sparepart->fresh()->stock);

        // Delete the part
        $part->delete();
        $this->assertEquals($initialStock, $sparepart->fresh()->stock);
    }
}
