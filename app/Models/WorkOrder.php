<?php

namespace App\Models;

use App\Enums\WorkOrderStatus;
use Database\Factories\WorkOrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WorkOrder extends Model
{
    /** @use HasFactory<WorkOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'vehicle_id',
        'current_odometer',
        'complaint_notes',
        'status',
        'total_services',
        'total_parts',
        'discount_type',
        'discount_rate',
        'discount',
        'grand_total',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => WorkOrderStatus::class,
            'current_odometer' => 'integer',
            'total_services' => 'decimal:2',
            'total_parts' => 'decimal:2',
            'discount_rate' => 'decimal:2',
            'discount' => 'decimal:2',
            'grand_total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Customer, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo<Vehicle, $this>
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * @return HasMany<WorkOrderService, $this>
     */
    public function workOrderServices(): HasMany
    {
        return $this->hasMany(WorkOrderService::class);
    }

    /**
     * @return HasMany<WorkOrderPart, $this>
     */
    public function workOrderParts(): HasMany
    {
        return $this->hasMany(WorkOrderPart::class);
    }

    /**
     * @return HasOne<Invoice, $this>
     */
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function recalculateTotals(): void
    {
        $this->total_services = $this->workOrderServices()->sum('price');
        $this->total_parts = $this->workOrderParts()->sum('subtotal');
        $subtotal = $this->total_services + $this->total_parts;

        if ($this->discount_type === 'percent') {
            $this->discount = $subtotal * ((float) $this->discount_rate / 100);
        } else {
            $this->discount = (float) $this->discount_rate;
        }

        $this->discount = min($subtotal, max(0, $this->discount));
        $this->grand_total = max(0, $subtotal - $this->discount);
        $this->save();
    }
}
