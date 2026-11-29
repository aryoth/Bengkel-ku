<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'SVC-'.strtoupper(fake()->unique()->bothify('###??')),
            'name' => fake()->randomElement([
                'Ganti Oli & Filter',
                'Tune Up Mesin 4 Silinder',
                'Kuras Minyak Rem',
                'Overhaul Rem Depan & Belakang',
                'Spooring & Balancing 4 Roda',
                'Flushing Radiator Coolant',
            ]),
            'standard_price' => fake()->randomElement([75000, 150000, 250000, 350000, 500000]),
        ];
    }
}
