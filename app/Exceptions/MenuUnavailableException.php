<?php

namespace App\Exceptions;

class MenuUnavailableException extends KrustyKrabException
{
    protected int $status = 409;

    public function __construct(
        private readonly int $menuId,
        private readonly string $menuName
    ) {
        parent::__construct("Menu {$menuName} sedang tidak tersedia");
        $this->context = ['menu_id' => $menuId, 'menu_name' => $menuName];
    }

    public function getMenuId(): int
    {
        return $this->menuId;
    }

    public function getMenuName(): string
    {
        return $this->menuName;
    }
}
