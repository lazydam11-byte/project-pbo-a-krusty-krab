<?php

namespace App\Enums;

enum StockMovementType: string
{
    case RESTOCK = 'restock';
    case ADJUSTMENT = 'adjustment';
    case SALE = 'sale';
    case RETURN = 'return';

    public function signedQuantity(int $quantity): int
    {
        return match ($this) {
            self::SALE => -abs($quantity),
            self::RESTOCK, self::RETURN => abs($quantity),
            self::ADJUSTMENT => $quantity,
        };
    }
}
