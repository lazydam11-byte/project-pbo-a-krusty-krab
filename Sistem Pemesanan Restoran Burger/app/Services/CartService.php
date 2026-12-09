<?php

namespace App\Services;

use App\Contracts\CartRepositoryInterface;
use App\Contracts\MenuRepositoryInterface;
use App\Exceptions\InvalidIngredientRemovalException;
use App\Exceptions\InvalidQuantityException;
use App\Exceptions\MenuUnavailableException;
use App\Models\CartItem;
use App\Models\Menu;

class CartService
{
    public function __construct(
        private readonly CartRepositoryInterface $carts,
        private readonly MenuRepositoryInterface $menus,
        private readonly PriceCalculator $calculator
    ) {}

    public function addItem(int $userId, int $menuId, int $quantity, array $removedIngredientIds = []): CartItem
    {
        $this->assertValidQuantity($quantity);

        $menu = $this->menus->find($menuId);

        if (! $menu->is_available) {
            throw new MenuUnavailableException($menu->id, $menu->name);
        }

        $removedIds = $this->validateRemovedIngredients($menu, $removedIngredientIds);
        $cart = $this->carts->findActiveByUser($userId);

        // Gabungkan jika menu dan pengurangan bahan sama
        $existing = $this->carts->findMatchingItem($cart, $menu->id, $removedIds);

        if ($existing !== null) {
            return $this->carts->updateItemQuantity($existing, $existing->quantity + $quantity);
        }

        return $this->carts->addItem($cart, [
            'menu_id' => $menu->id,
            'quantity' => $quantity,
            'unit_price' => $menu->price,
            'removed_ingredient_ids' => $removedIds,
        ]);
    }

    public function updateQuantity(int $userId, int $itemId, int $quantity): CartItem
    {
        $this->assertValidQuantity($quantity);

        $cart = $this->carts->findActiveByUser($userId);
        $item = $this->carts->findItem($cart, $itemId);

        return $this->carts->updateItemQuantity($item, $quantity);
    }

    public function removeItem(int $userId, int $itemId): void
    {
        $cart = $this->carts->findActiveByUser($userId);
        $item = $this->carts->findItem($cart, $itemId);

        $this->carts->removeItem($item);
    }

    public function summary(int $userId): array
    {
        $cart = $this->carts->findActiveByUser($userId);

        $items = $cart->items->map(fn(CartItem $item) => [
            'id' => $item->id,
            'menu_id' => $item->menu_id,
            'menu_name' => $item->menu->name,
            'category' => $item->menu->category->value,
            'unit_price' => (float) $item->unit_price,
            'quantity' => $item->quantity,
            'removed_ingredients' => $item->removedIngredients->pluck('name')->values()->all(),
            'line_total' => $this->calculator->lineTotal($item->unit_price, $item->quantity),
        ])->values()->all();

        return [
            'cart_id' => $cart->id,
            'items' => $items,
            'total_quantity' => (int) $cart->items->sum('quantity'),
            'subtotal' => $this->calculator->subtotal($cart->items),
        ];
    }

    private function assertValidQuantity(int $quantity): void
    {
        if ($quantity < 1) {
            throw new InvalidQuantityException($quantity);
        }
    }

    private function validateRemovedIngredients(Menu $menu, array $ids): array
    {
        $unique = array_values(array_unique(array_map('intval', $ids)));
        sort($unique);

        foreach ($unique as $id) {
            $ingredient = $menu->ingredients->firstWhere('id', $id);

            if ($ingredient === null) {
                throw new InvalidIngredientRemovalException($menu->name, "ID {$id}");
            }

            if (! $ingredient->pivot->is_removable) {
                throw new InvalidIngredientRemovalException($menu->name, $ingredient->name);
            }
        }

        return $unique;
    }
}
