<?php

namespace Database\Factories;

use App\Models\Sparepart;
use App\Models\WorkOrder;
use App\Models\WorkOrderPart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkOrderPart>
 */
class WorkOrderPartFactory extends Factory
{
    protected $model = WorkOrderPart::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $qty = fake()->numberBetween(1, 4);
        $costPrice = fake()->randomElement([50000, 100000, 200000]);
        $sellingPrice = $costPrice * 1.3;

        return [
            'work_order_id' => WorkOrder::factory(),
            'sparepart_id' => Sparepart::factory(),
            'part_name' => fake()->word(),
            'qty' => $qty,
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'subtotal' => $sellingPrice * $qty,
        ];
    }
}
