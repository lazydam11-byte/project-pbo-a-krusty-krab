<?php

namespace App\Repositories;

use App\Contracts\CartRepositoryInterface;
use App\Models\Cart;
use App\Models\CartItem;

class EloquentCartRepository extends BaseRepository implements CartRepositoryInterface
{
    public function __construct(Cart $model)
    {
        parent::__construct($model);
    }

    public function findActiveByUser(int $userId): Cart
    {
        $cart = $this->model->newQuery()->firstOrCreate([
            'user_id' => $userId,
            'status' => Cart::STATUS_ACTIVE,
        ]);

        return $cart->load('items.menu', 'items.removedIngredients');
    }

    public function findItem(Cart $cart, int $itemId): CartItem
    {
        return $cart->items()->findOrFail($itemId);
    }

    public function findMatchingItem(Cart $cart, int $menuId, array $removedIngredientIds): ?CartItem
    {
        $candidates = $cart->items()
            ->where('menu_id', $menuId)
            ->with('removedIngredients')
            ->get();

        return $candidates->first(function (CartItem $item) use ($removedIngredientIds) {
            $ids = $item->removedIngredients
                ->pluck('id')
                ->map(fn($id) => (int) $id)
                ->sort()
                ->values()
                ->all();

            return $ids === $removedIngredientIds;
        });
    }

    public function addItem(Cart $cart, array $data): CartItem
    {
        $item = $cart->items()->create([
            'menu_id' => $data['menu_id'],
            'quantity' => $data['quantity'],
            'unit_price' => $data['unit_price'],
        ]);

        $item->removedIngredients()->sync($data['removed_ingredient_ids'] ?? []);

        return $item;
    }

    public function updateItemQuantity(CartItem $item, int $quantity): CartItem
    {
        $item->update(['quantity' => $quantity]);

        return $item;
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
    }

    public function markCheckedOut(Cart $cart): void
    {
        $cart->update(['status' => Cart::STATUS_CHECKED_OUT]);
    }
}
