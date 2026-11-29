<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\WorkOrder;
use App\Models\WorkOrderService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkOrderService>
 */
class WorkOrderServiceFactory extends Factory
{
    protected $model = WorkOrderService::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'work_order_id' => WorkOrder::factory(),
            'service_id' => Service::factory(),
            'service_name' => fake()->randomElement(['Ganti Oli & Filter', 'Tune Up Mesin', 'Cek Kaki-Kaki']),
            'price' => fake()->randomElement([100000, 150000, 250000]),
        ];
    }
}
