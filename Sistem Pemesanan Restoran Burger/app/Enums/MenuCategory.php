<?php

namespace App\Enums;

enum MenuCategory: string
{
    case BURGER = 'burger';
    case BEVERAGE = 'beverage';
    case SIDEDISH = 'sidedish';

    public function label(): string
    {
        return match ($this) {
            self::BURGER => 'Burger',
            self::BEVERAGE => 'Minuman',
            self::SIDEDISH => 'Side Dish',
        };
    }

    public function isCustomizable(): bool
    {
        return $this === self::BURGER;
    }
}
