<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case QRIS = 'qris';
    case TRANSFER = 'transfer';

    public function label(): string
    {
        return match ($this) {
            self::QRIS => 'QRIS',
            self::TRANSFER => 'Transfer Bank / E-Wallet',
        };
    }

    public function requiresProvider(): bool
    {
        return $this === self::TRANSFER;
    }
}
