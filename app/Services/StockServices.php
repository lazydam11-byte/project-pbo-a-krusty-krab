<?php

namespace App\Services;

use App\Contracts\MenuRepositoryInterface;
use App\Contracts\StockMovementRepositoryInterface;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

class StockService
{
    public function __construct(
        private readonly MenuRepositoryInterface $menus,
        private readonly StockMovementRepositoryInterface $movements
    ) {
    }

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

    public function adjust(int $menuId, StockMovementType $type, int $quantity, int $userId, ?string $note = null): Menu
    {
        if (! in_array($type, [StockMovementType::RESTOCK, StockMovementType::ADJUSTMENT], true)) {
            throw new InvalidArgumentException("Tipe {$type->value} tidak dapat dipakai untuk penyesuaian manual");
        }

        $menu = $this->menus->find($menuId);
        $delta = $type->signedQuantity($quantity);

        if ($menu->stock + $delta < 0) {
            throw new InsufficientStockException($menu->name, abs($delta), $menu->stock);
        }

        $this->apply($menu, $type, $quantity, $userId, $note);

        return $menu;
    }

    public function history(?int $menuId = null): Collection
    {
        return $this->movements->all($menuId);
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