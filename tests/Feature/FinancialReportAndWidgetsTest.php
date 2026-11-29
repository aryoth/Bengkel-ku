<?php

namespace Tests\Feature;

use App\Filament\Pages\FinancialReport;
use App\Filament\Widgets\ActiveWorkOrders;
use App\Filament\Widgets\LowStockAlert;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\WorkshopStatsOverview;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FinancialReportAndWidgetsTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_admin_can_access_dashboard_page(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin')
            ->assertSuccessful();

        Livewire::actingAs($this->admin)
            ->test(WorkshopStatsOverview::class)
            ->assertSee('Omzet Bulan Ini')
            ->assertSee('Estimasi Laba Kotor');

        Livewire::actingAs($this->admin)
            ->test(ActiveWorkOrders::class)
            ->assertSuccessful();

        Livewire::actingAs($this->admin)
            ->test(LowStockAlert::class)
            ->assertSuccessful();

        Livewire::actingAs($this->admin)
            ->test(RevenueChart::class)
            ->assertSuccessful();
    }

    public function test_admin_can_access_financial_report_page(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/financial-report')
            ->assertSuccessful()
            ->assertSee('Laporan Pembukuan')
            ->assertSee('Arus Kas Masuk (Riil)');
    }

    public function test_financial_report_calculation_accuracy(): void
    {
        $workOrder = WorkOrder::factory()->create([
            'discount_type' => 'fixed',
            'discount_rate' => 20000,
            'discount' => 20000,
            'total_services' => 100000,
            'total_parts' => 200000,
            'grand_total' => 280000,
        ]);

        WorkOrderService::factory()->create([
            'work_order_id' => $workOrder->id,
            'price' => 100000,
        ]);

        $part = Sparepart::factory()->create([
            'cost_price' => 70000,
            'selling_price' => 100000,
        ]);

        WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'sparepart_id' => $part->id,
            'part_name' => $part->name,
            'qty' => 2,
            'cost_price' => 70000,
            'selling_price' => 100000,
            'subtotal' => 200000,
        ]);

        $invoice = Invoice::factory()->create([
            'work_order_id' => $workOrder->id,
            'invoice_date' => now()->toDateString(),
            'grand_total' => 280000,
            'paid_amount' => 150000,
        ]);

        Payment::factory()->create([
            'invoice_id' => $invoice->id,
            'payment_date' => now()->toDateString(),
            'amount' => 150000,
        ]);

        Livewire::actingAs($this->admin)
            ->test(FinancialReport::class)
            ->assertSee('Rp 280.000')
            ->assertSee('Rp 150.000')
            ->assertSee('Rp 130.000');
    }

    public function test_admin_can_export_financial_report_to_excel_csv(): void
    {
        $workOrder = WorkOrder::factory()->create([
            'total_services' => 150000,
            'total_parts' => 100000,
            'discount' => 0,
            'grand_total' => 250000,
        ]);

        Invoice::factory()->create([
            'work_order_id' => $workOrder->id,
            'invoice_date' => now()->toDateString(),
            'grand_total' => 250000,
            'paid_amount' => 250000,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('financial-report.export.excel', [
                'startDate' => now()->startOfMonth()->format('Y-m-d'),
                'endDate' => now()->format('Y-m-d'),
            ]));

        $response->assertSuccessful();
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('attachment; filename=', $response->headers->get('Content-Disposition') ?? '');
    }

    public function test_admin_can_view_official_pdf_financial_report(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('financial-report.export.pdf', [
                'startDate' => now()->startOfMonth()->format('Y-m-d'),
                'endDate' => now()->format('Y-m-d'),
            ]));

        $response->assertSuccessful();
        $response->assertSee('Laporan Pembukuan');
        $response->assertSee('BENGKEL-KU');
        $response->assertSee('Cetak / Simpan sebagai PDF (A4)');
    }

    public function test_guest_cannot_export_financial_report(): void
    {
        $this->get(route('financial-report.export.excel'))
            ->assertRedirect(route('filament.admin.auth.login'));

        $this->get(route('financial-report.export.pdf'))
            ->assertRedirect(route('filament.admin.auth.login'));
    }
}
