<?php

namespace App\Services;

use App\Contracts\MenuRepositoryInterface;
use App\Enums\MenuCategory;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;

class MenuService
{
    public function __construct(private readonly MenuRepositoryInterface $menus){}

    public function list(?MenuCategory $category = null): Collection
    {
        return $this->menus->all($category);
    }

    public function find(int $id): Menu
    {
        return $this->menus->find($id);
    }

    public function create(array $data): Menu
    {
        $category = MenuCategory::from($data['category']);

        $menu = $this->menus->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'category' => $category,
            'stock' => $data['stock'] ?? 0,
            'is_available' => $data['is_available'] ?? true,
        ]);

        if ($category->isCustomizable() && ! empty($data['ingredients'])) {
            $this->menus->syncIngredients($menu, $this->mapIngredients($data['ingredients']));
        }

        return $this->menus->find($menu->id);
    }

    public function update(int $id, array $data): Menu
    {
        $menu = $this->menus->find($id);

        $this->menus->update($menu, Arr::only($data, ['name', 'description', 'price', 'category', 'is_available']));

        return $this->menus->find($id);
    }

    public function remove(int $id): void
    {
        $this->menus->delete($this->menus->find($id));
    }

    private function mapIngredients(array $ingredients): array
    {
        return collect($ingredients)
            ->mapWithKeys(fn (array $item) => [
                $item['id'] => ['is_removable' => (bool) ($item['is_removable'] ?? true)],
            ])
            ->all();
    }
}