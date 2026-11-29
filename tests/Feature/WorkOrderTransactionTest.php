<?php

namespace Tests\Feature;

use App\Enums\StockMutationType;
use App\Enums\WorkOrderStatus;
use App\Models\Sparepart;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkOrderTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_admin_can_view_work_orders_page(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/work-orders')
            ->assertSuccessful();
    }

    public function test_adding_work_order_part_deducts_stock_and_creates_mutation(): void
    {
        $sparepart = Sparepart::factory()->create([
            'stock' => 20,
            'cost_price' => 50000,
            'selling_price' => 75000,
        ]);

        $workOrder = WorkOrder::factory()->create([
            'status' => WorkOrderStatus::InProgress,
        ]);

        $partItem = WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'sparepart_id' => $sparepart->id,
            'part_name' => $sparepart->name,
            'qty' => 3,
            'cost_price' => $sparepart->cost_price,
            'selling_price' => $sparepart->selling_price,
            'subtotal' => 3 * $sparepart->selling_price,
        ]);

        $this->assertEquals(17, $sparepart->fresh()->stock);

        $this->assertDatabaseHas('stock_mutations', [
            'sparepart_id' => $sparepart->id,
            'type' => StockMutationType::Out->value,
            'qty' => 3,
            'balance_after' => 17,
        ]);
    }

    public function test_updating_part_qty_adjusts_stock_and_mutation(): void
    {
        $sparepart = Sparepart::factory()->create([
            'stock' => 15,
        ]);

        $workOrder = WorkOrder::factory()->create();

        $partItem = WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'sparepart_id' => $sparepart->id,
            'part_name' => $sparepart->name,
            'qty' => 2,
            'cost_price' => 50000,
            'selling_price' => 75000,
            'subtotal' => 150000,
        ]);

        $this->assertEquals(13, $sparepart->fresh()->stock);

        // Increase qty from 2 to 5 (+3 more needed)
        $partItem->update(['qty' => 5]);

        $this->assertEquals(10, $sparepart->fresh()->stock);
        $this->assertDatabaseHas('stock_mutations', [
            'sparepart_id' => $sparepart->id,
            'type' => StockMutationType::Out->value,
            'qty' => 3,
            'balance_after' => 10,
        ]);

        // Decrease qty from 5 to 1 (-4 returned)
        $partItem->update(['qty' => 1]);

        $this->assertEquals(14, $sparepart->fresh()->stock);
        $this->assertDatabaseHas('stock_mutations', [
            'sparepart_id' => $sparepart->id,
            'type' => StockMutationType::In->value,
            'qty' => 4,
            'balance_after' => 14,
        ]);
    }

    public function test_deleting_part_restores_stock(): void
    {
        $sparepart = Sparepart::factory()->create([
            'stock' => 10,
        ]);

        $workOrder = WorkOrder::factory()->create();

        $partItem = WorkOrderPart::create([
            'work_order_id' => $workOrder->id,
            'sparepart_id' => $sparepart->id,
            'part_name' => $sparepart->name,
            'qty' => 4,
            'cost_price' => 50000,
            'selling_price' => 75000,
            'subtotal' => 300000,
        ]);

        $this->assertEquals(6, $sparepart->fresh()->stock);

        $partItem->delete();

        $this->assertEquals(10, $sparepart->fresh()->stock);
        $this->assertDatabaseHas('stock_mutations', [
            'sparepart_id' => $sparepart->id,
            'type' => StockMutationType::In->value,
            'qty' => 4,
            'balance_after' => 10,
        ]);
    }

    public function test_percentage_discount_calculation(): void
    {
        $workOrder = WorkOrder::factory()->create([
            'discount_type' => 'percent',
            'discount_rate' => 25,
        ]);

        WorkOrderService::factory()->create([
            'work_order_id' => $workOrder->id,
            'price' => 100000,
        ]);

        WorkOrderPart::factory()->create([
            'work_order_id' => $workOrder->id,
            'subtotal' => 300000,
        ]);

        $workOrder->recalculateTotals();

        // Subtotal = 100.000 + 300.000 = 400.000
        // 25% discount = 100.000
        // Grand total = 300.000
        $this->assertEquals(100000, (float) $workOrder->discount);
        $this->assertEquals(300000, (float) $workOrder->grand_total);
    }

    public function test_fixed_nominal_discount_calculation(): void
    {
        $workOrder = WorkOrder::factory()->create([
            'discount_type' => 'fixed',
            'discount_rate' => 50000,
        ]);

        WorkOrderService::factory()->create([
            'work_order_id' => $workOrder->id,
            'price' => 100000,
        ]);

        WorkOrderPart::factory()->create([
            'work_order_id' => $workOrder->id,
            'subtotal' => 300000,
        ]);

        $workOrder->recalculateTotals();

        // Subtotal = 400.000
        // Nominal discount = 50.000
        // Grand total = 350.000
        $this->assertEquals(50000, (float) $workOrder->discount);
        $this->assertEquals(350000, (float) $workOrder->grand_total);
    }
}
