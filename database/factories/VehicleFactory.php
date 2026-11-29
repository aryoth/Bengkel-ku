<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $prefixes = ['B', 'D', 'F', 'AB', 'L', 'N'];
        $letters = ['AA', 'BC', 'XYZ', 'KL', 'AB'];

        return [
            'customer_id' => Customer::factory(),
            'license_plate' => fake()->randomElement($prefixes).' '.fake()->numberBetween(1000, 9999).' '.fake()->randomElement($letters),
            'brand' => fake()->randomElement(['Toyota', 'Honda', 'Daihatsu', 'Mitsubishi', 'Suzuki', 'Nissan']),
            'model' => fake()->randomElement(['Avanza', 'Innova', 'Brio', 'Xpander', 'Ertiga', 'Livina']),
            'year' => (string) fake()->numberBetween(2012, 2024),
            'transmission' => fake()->randomElement(['Manual', 'Automatic']),
        ];
    }
}
