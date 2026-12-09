<?php

namespace App\Enums;

enum UserRole: string
{
    case CUSTOMER = 'customer';
    case CASHIER = 'cashier';
    case MANAGER = 'manager';

    public function isStaff(): bool
    {
        return $this === self::CASHIER || $this === self::MANAGER;
    }

    public function canManageMenu(): bool
    {
        return $this === self::MANAGER;
    }

    public function canConfirmOrder(): bool
    {
        return $this === self::CASHIER;
    }
}
