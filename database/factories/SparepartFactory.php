<?php

namespace Database\Factories;

use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sparepart>
 */
class SparepartFactory extends Factory
{
    protected $model = Sparepart::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $costPrice = fake()->randomElement([45000, 85000, 150000, 280000, 450000]);
        $sellingPrice = $costPrice * fake()->randomFloat(2, 1.25, 1.50);

        return [
            'part_number' => 'PRT-'.strtoupper(fake()->unique()->bothify('####??')),
            'name' => fake()->randomElement([
                'Oli Mesin 10W-40 4L',
                'Filter Oli Original',
                'Kampas Rem Depan',
                'Busi Iridium',
                'Minyak Rem DOT 4 300ml',
                'Air Radiator Coolant 4L',
            ]),
            'unit' => fake()->randomElement(['pcs', 'botol', 'set', 'liter']),
            'stock' => fake()->numberBetween(5, 50),
            'min_stock' => 5,
            'cost_price' => $costPrice,
            'selling_price' => round($sellingPrice, -3),
        ];
    }
}
