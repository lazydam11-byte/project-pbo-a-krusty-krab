<?php

namespace App\Exceptions;

class InvalidIngredientRemovalException extends KrustyKrabException
{
    public function __construct(
        private readonly string $menuName,
        private readonly string $ingredientName
    ) {
        parent::__construct("Bahan {$ingredientName} tidak dapat dikurangi dari menu {$menuName}");
        $this->context = ['menu_name' => $menuName, 'ingredient_name' => $ingredientName];
    }

    public function getMenuName(): string
    {
        return $this->menuName;
    }

    public function getIngredientName(): string
    {
        return $this->ingredientName;
    }
}
