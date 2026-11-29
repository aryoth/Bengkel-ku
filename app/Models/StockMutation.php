<?php

namespace App\Models;

use App\Enums\StockMutationType;
use Database\Factories\StockMutationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMutation extends Model
{
    /** @use HasFactory<StockMutationFactory> */
    use HasFactory;

    protected $fillable = [
        'sparepart_id',
        'type',
        'qty',
        'balance_after',
        'reference',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => StockMutationType::class,
            'qty' => 'integer',
            'balance_after' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Sparepart, $this>
     */
    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }
}
