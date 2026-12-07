<?php

namespace App\Services;

use App\Contracts\MenuRepositoryInterface;
use App\Contracts\StockMovementRepositoryInterface;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Menu;

class StockService
{
    public function __construct(
        private readonly MenuRepositoryInterface $menus,
        private readonly StockMovementRepositoryInterface $movements
    ) {}

    public function deduct(Menu $menu, int $quantity, int $userId, ?string $note = null): void
    {
        if ($menu->stock < $quantity) {
            throw new InsufficientStockException($menu->name, $quantity, $menu->stock);
        }

        $this->apply($menu, StockMovementType::SALE, $quantity, $userId, $note);
    }

    public function restore(Menu $menu, int $quantity, int $userId, ?string $note = null): void
    {
        $this->apply($menu, StockMovementType::RETURN, $quantity, $userId, $note);
    }

    private function apply(Menu $menu, StockMovementType $type, int $quantity, int $userId, ?string $note): void
    {
        $delta = $type->signedQuantity($quantity);
        $newStock = $menu->stock + $delta;

        $this->menus->updateStock($menu, $newStock);

        $this->movements->record([
            'menu_id' => $menu->id,
            'user_id' => $userId,
            'type' => $type,
            'quantity' => $delta,
            'stock_after' => $newStock,
            'note' => $note,
        ]);
    }
}
