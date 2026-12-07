<?php

namespace App\Services;

use App\Contracts\MenuRepositoryInterface;
use App\Enums\MenuCategory;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

class MenuService
{
    public function __construct(private readonly MenuRepositoryInterface $menus) {}

    public function list(?MenuCategory $category = null): Collection
    {
        return $this->menus->all($category);
    }

    public function find(int $id): Menu
    {
        return $this->menus->find($id);
    }
}
