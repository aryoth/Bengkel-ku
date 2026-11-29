<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $grandTotal = fake()->randomElement([250000, 500000, 750000, 1200000]);

        return [
            'invoice_number' => 'INV-'.date('ym').'-'.fake()->unique()->numerify('####'),
            'work_order_id' => WorkOrder::factory(),
            'invoice_date' => now(),
            'due_date' => now()->addDays(7),
            'grand_total' => $grandTotal,
            'paid_amount' => 0,
            'payment_status' => PaymentStatus::Unpaid,
        ];
    }
}
