<?php

namespace Database\Factories;

use App\Enums\WorkOrderStatus;
use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkOrder>
 */
class WorkOrderFactory extends Factory
{
    protected $model = WorkOrder::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_number' => 'WO-'.date('ym').'-'.fake()->unique()->numerify('####'),
            'customer_id' => Customer::factory(),
            'vehicle_id' => fn (array $attributes) => Vehicle::factory()->create(['customer_id' => $attributes['customer_id']])->id,
            'current_odometer' => fake()->numberBetween(10000, 150000),
            'complaint_notes' => fake()->sentence(),
            'status' => WorkOrderStatus::Draft,
            'total_services' => 0,
            'total_parts' => 0,
            'discount_type' => 'fixed',
            'discount_rate' => 0,
            'discount' => 0,
            'grand_total' => 0,
        ];
    }
}
