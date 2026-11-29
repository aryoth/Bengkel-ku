<?php

namespace Database\Factories;

use App\Enums\StockMutationType;
use App\Models\Sparepart;
use App\Models\StockMutation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMutation>
 */
class StockMutationFactory extends Factory
{
    protected $model = StockMutation::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sparepart_id' => Sparepart::factory(),
            'type' => StockMutationType::In,
            'qty' => 10,
            'balance_after' => 20,
            'reference' => 'Restock awal',
        ];
    }
}
