<?php

namespace App\Contracts;

use App\Models\Cart;
use App\Models\CartItem;

interface CartRepositoryInterface
{
    public function findActiveByUser(int $userId): Cart;

    public function findItem(Cart $cart, int $itemId): CartItem;

    public function findMatchingItem(Cart $cart, int $menuId, array $removedIngredientIds): ?CartItem;

    public function addItem(Cart $cart, array $data): CartItem;

    public function updateItemQuantity(CartItem $item, int $quantity): CartItem;

    public function removeItem(CartItem $item): void;

    public function markCheckedOut(Cart $cart): void;
}
