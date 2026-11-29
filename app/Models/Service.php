<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'standard_price',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'standard_price' => 'decimal:2',
        ];
    }

    /**
     * @return HasMany<WorkOrderService, $this>
     */
    public function workOrderServices(): HasMany
    {
        return $this->hasMany(WorkOrderService::class);
    }
}
