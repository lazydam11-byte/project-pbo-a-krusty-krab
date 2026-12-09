<?php

namespace App\Repositories;

use App\Contracts\MenuRepositoryInterface;
use App\Enums\MenuCategory;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;

class EloquentMenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    public function all(?MenuCategory $category = null): Collection
    {
        return $this->model->newQuery()
            ->when($category, fn($query) => $query->where('category', $category->value))
            ->orderBy('category')
            ->orderBy('name')
            ->get();
    }

    public function find(int $id): Menu
    {
        return $this->model->newQuery()->with('ingredients')->findOrFail($id);
    }

    public function create(array $data): Menu
    {
        return $this->model->newQuery()->create($data);
    }

    public function update(Menu $menu, array $data): Menu
    {
        $menu->update($data);

        return $menu;
    }

    public function delete(Menu $menu): void
    {
        $menu->delete();
    }

    public function updateStock(Menu $menu, int $stock): void
    {
        $menu->update(['stock' => $stock]);
    }

    public function syncIngredients(Menu $menu, array $ingredients): void
    {
        $menu->ingredients()->sync($ingredients);
    }
}
