<?php

namespace App\Exceptions;

class InvalidQuantityException extends KrustyKrabException
{
    public function __construct(private readonly int $quantity)
    {
        parent::__construct("Jumlah pesanan minimal 1, diterima: {$quantity}");
        $this->context = ['quantity' => $quantity];
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }
}
