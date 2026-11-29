<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoicingAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_admin_can_view_invoices_page(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/invoices')
            ->assertSuccessful();
    }

    public function test_admin_can_view_printable_a4_invoice(): void
    {
        $invoice = Invoice::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('invoices.print', ['invoice' => $invoice->id]))
            ->assertSuccessful()
            ->assertSee($invoice->invoice_number)
            ->assertSee('BENGKEL-KU');
    }

    public function test_admin_can_view_printable_thermal_invoice(): void
    {
        $invoice = Invoice::factory()->create();

        $this->actingAs($this->admin)
            ->get(route('invoices.print', ['invoice' => $invoice->id, 'format' => 'thermal']))
            ->assertSuccessful()
            ->assertSee($invoice->invoice_number)
            ->assertSee('TOTAL:');
    }

    public function test_recording_payment_updates_invoice_status_accurately(): void
    {
        $invoice = Invoice::factory()->create([
            'grand_total' => 500000,
            'paid_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid,
        ]);

        // 1. Partial Payment of Rp 200.000
        Payment::create([
            'invoice_id' => $invoice->id,
            'payment_date' => now(),
            'amount' => 200000,
            'method' => PaymentMethod::Cash,
        ]);
        $invoice->recalculatePaymentStatus();

        $this->assertEquals(200000, (float) $invoice->fresh()->paid_amount);
        $this->assertEquals(PaymentStatus::Partial, $invoice->fresh()->payment_status);

        // 2. Final Payment of Rp 300.000
        Payment::create([
            'invoice_id' => $invoice->id,
            'payment_date' => now(),
            'amount' => 300000,
            'method' => PaymentMethod::Transfer,
        ]);
        $invoice->recalculatePaymentStatus();

        $this->assertEquals(500000, (float) $invoice->fresh()->paid_amount);
        $this->assertEquals(PaymentStatus::Paid, $invoice->fresh()->payment_status);
    }
}
