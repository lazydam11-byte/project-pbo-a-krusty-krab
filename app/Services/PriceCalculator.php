<?php

namespace App\Services;

class PriceCalculator
{
    public function lineTotal(float|string $unitPrice, int $quantity): float
    {
        return round((float) $unitPrice * $quantity, 2);
    }

    public function subtotal(iterable $items): float
    {
        $total = 0.0;

        foreach ($items as $item) {
            $total += $this->lineTotal($item->unit_price, $item->quantity);
        }

        return round($total, 2);
    }
}
