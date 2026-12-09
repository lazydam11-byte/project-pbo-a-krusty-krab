<?php

namespace App\Exceptions;

class InsufficientStockException extends KrustyKrabException
{
    protected int $status = 409;

    public function __construct(
        private readonly string $menuName,
        private readonly int $requested,
        private readonly int $available
    ) {
        parent::__construct("Stok {$menuName} tidak cukup (diminta {$requested}, tersedia {$available})");
        $this->context = [
            'menu_name' => $menuName,
            'requested' => $requested,
            'available' => $available,
        ];
    }

    public function getMenuName(): string
    {
        return $this->menuName;
    }

    public function getRequested(): int
    {
        return $this->requested;
    }

    public function getAvailable(): int
    {
        return $this->available;
    }
}
