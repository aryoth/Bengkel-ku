<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Sparepart;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use App\Models\WorkOrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopDataModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_vehicles_relationship(): void
    {
        $customer = Customer::factory()->create(['name' => 'Budi Santoso']);
        $vehicle = Vehicle::factory()->create([
            'customer_id' => $customer->id,
            'license_plate' => 'B 1234 ABC',
        ]);

        $this->assertCount(1, $customer->vehicles);
        $this->assertEquals('B 1234 ABC', $customer->vehicles->first()->license_plate);
        $this->assertEquals($customer->id, $vehicle->customer->id);
    }

    public function test_sparepart_low_stock_indicator(): void
    {
        $part = Sparepart::factory()->create([
            'stock' => 3,
            'min_stock' => 5,
        ]);

        $this->assertTrue($part->isLowStock());

        $part->update(['stock' => 10]);
        $this->assertFalse($part->isLowStock());
    }

    public function test_work_order_recalculates_totals_correctly(): void
    {
        $workOrder = WorkOrder::factory()->create([
            'discount_type' => 'fixed',
            'discount_rate' => 20000,
            'discount' => 20000,
        ]);

        WorkOrderService::factory()->create([
            'work_order_id' => $workOrder->id,
            'price' => 100000,
        ]);

        WorkOrderPart::factory()->create([
            'work_order_id' => $workOrder->id,
            'selling_price' => 50000,
            'qty' => 2,
            'subtotal' => 100000,
        ]);

        $workOrder->recalculateTotals();

        $this->assertEquals(100000, (float) $workOrder->total_services);
        $this->assertEquals(100000, (float) $workOrder->total_parts);
        $this->assertEquals(180000, (float) $workOrder->grand_total);
    }

    public function test_invoice_recalculates_payment_status_correctly(): void
    {
        $invoice = Invoice::factory()->create([
            'grand_total' => 300000,
            'paid_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid,
        ]);

        Payment::factory()->create([
            'invoice_id' => $invoice->id,
            'amount' => 100000,
            'method' => PaymentMethod::Cash,
        ]);

        $invoice->recalculatePaymentStatus();
        $this->assertEquals(PaymentStatus::Partial, $invoice->payment_status);
        $this->assertEquals(100000, (float) $invoice->paid_amount);

        Payment::factory()->create([
            'invoice_id' => $invoice->id,
            'amount' => 200000,
            'method' => PaymentMethod::Transfer,
        ]);

        $invoice->recalculatePaymentStatus();
        $this->assertEquals(PaymentStatus::Paid, $invoice->payment_status);
        $this->assertEquals(300000, (float) $invoice->paid_amount);
    }
}
