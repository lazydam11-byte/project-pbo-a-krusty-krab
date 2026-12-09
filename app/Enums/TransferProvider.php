<?php

namespace App\Enums;

enum TransferProvider: string
{
    case GOPAY = 'gopay';
    case DANA = 'dana';
    case SHOPEEPAY = 'shopeepay';

    public function label(): string
    {
        return match ($this) {
            self::GOPAY => 'GoPay',
            self::DANA => 'DANA',
            self::SHOPEEPAY => 'ShopeePay',
        };
    }
}
