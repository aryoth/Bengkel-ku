<?php

namespace App\Observers;

use App\Enums\StockMutationType;
use App\Models\StockMutation;
use App\Models\WorkOrderPart;

class WorkOrderPartObserver
{
    public function created(WorkOrderPart $part): void
    {
        $sparepart = $part->sparepart;
        if (! $sparepart) {
            return;
        }

        $sparepart->decrement('stock', $part->qty);
        $orderNumber = $part->workOrder?->order_number ?? 'WO';

        StockMutation::create([
            'sparepart_id' => $sparepart->id,
            'type' => StockMutationType::Out,
            'qty' => $part->qty,
            'balance_after' => $sparepart->fresh()->stock,
            'reference' => "Pemakaian Work Order: {$orderNumber}",
        ]);
    }

    public function updating(WorkOrderPart $part): void
    {
        if (! $part->isDirty('qty')) {
            return;
        }

        $sparepart = $part->sparepart;
        if (! $sparepart) {
            return;
        }

        $oldQty = (int) $part->getOriginal('qty');
        $newQty = (int) $part->qty;
        $diff = $newQty - $oldQty;

        if ($diff === 0) {
            return;
        }

        $orderNumber = $part->workOrder?->order_number ?? 'WO';

        if ($diff > 0) {
            $sparepart->decrement('stock', $diff);
            StockMutation::create([
                'sparepart_id' => $sparepart->id,
                'type' => StockMutationType::Out,
                'qty' => $diff,
                'balance_after' => $sparepart->fresh()->stock,
                'reference' => "Penambahan Qty Work Order: {$orderNumber}",
            ]);
        } else {
            $sparepart->increment('stock', abs($diff));
            StockMutation::create([
                'sparepart_id' => $sparepart->id,
                'type' => StockMutationType::In,
                'qty' => abs($diff),
                'balance_after' => $sparepart->fresh()->stock,
                'reference' => "Pengurangan Qty Work Order: {$orderNumber}",
            ]);
        }
    }

    public function deleted(WorkOrderPart $part): void
    {
        $sparepart = $part->sparepart;
        if (! $sparepart) {
            return;
        }

        $sparepart->increment('stock', $part->qty);
        $orderNumber = $part->workOrder?->order_number ?? 'WO';

        StockMutation::create([
            'sparepart_id' => $sparepart->id,
            'type' => StockMutationType::In,
            'qty' => $part->qty,
            'balance_after' => $sparepart->fresh()->stock,
            'reference' => "Pembatalan Item Work Order: {$orderNumber}",
        ]);
    }
}
