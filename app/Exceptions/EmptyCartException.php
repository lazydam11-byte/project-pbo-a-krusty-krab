<?php

namespace App\Exceptions;

class EmptyCartException extends KrustyKrabException
{
    public function __construct(private readonly int $cartId)
    {
        parent::__construct('Keranjang kosong, tambahkan menu sebelum checkout');
        $this->context = ['cart_id' => $cartId];
    }

    public function getCartId(): int
    {
        return $this->cartId;
    }
}
