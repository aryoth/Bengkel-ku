<?php

namespace App\Enums;

enum StockMutationType: string
{
    case In = 'in';
    case Out = 'out';
    case Adjustment = 'adjustment';

    public function getLabel(): string
    {
        return match ($this) {
            self::In => 'Masuk (Restock)',
            self::Out => 'Keluar (Pemakaian / Jual)',
            self::Adjustment => 'Penyesuaian (Opname)',
        };
    }
}
