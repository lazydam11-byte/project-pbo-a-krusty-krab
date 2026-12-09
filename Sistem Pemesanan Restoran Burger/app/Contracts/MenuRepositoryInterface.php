<?php

namespace App\Contracts;

use App\Enums\MenuCategory;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

interface MenuRepositoryInterface
{
    public function all(?MenuCategory $category = null): Collection;

    public function find(int $id): Menu;

    public function create(array $data): Menu;

    public function update(Menu $menu, array $data): Menu;

    public function delete(Menu $menu): void;

    public function updateStock(Menu $menu, int $stock): void;

    public function syncIngredients(Menu $menu, array $ingredients): void;
}
