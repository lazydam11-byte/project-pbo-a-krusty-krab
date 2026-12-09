<?php

namespace App\Services;

use App\Contracts\CartRepositoryInterface;
use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exceptions\MenuUnavailableException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Menu;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly CartRepositoryInterface $carts,
        private readonly StockServices $stock,
        private readonly PriceCalculator $calculator,
        private readonly ReceiptService $receipts
    ) {}

    public function checkout(int $userId): Order
    {
        $cart = $this->carts->findActiveByUser($userId);

        if ($cart->items->isEmpty()) {
            throw new EmptyCartException($cart->id);
        }

        return DB::transaction(function () use ($cart, $userId) {
            $order = $this->orders->create([
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $userId,
                'status' => OrderStatus::PENDING,
                'total' => $this->calculator->subtotal($cart->items),
            ], $this->buildOrderItems($cart));

            foreach ($cart->items->groupBy('menu_id') as $items) {
                $menu = $items->first()->menu;

                $this->guardAvailable($menu);

                $this->stock->deduct(
                    $menu,
                    (int) $items->sum('quantity'),
                    $userId,
                    "Order {$order->order_number}"
                );
            }

            $this->carts->markCheckedOut($cart);

            return $order;
        });
    }

    public function listForCustomer(int $userId): Collection
    {
        return $this->orders->allByCustomer($userId);
    }

    public function findForCustomer(int $userId, int $orderId): Order
    {
        return $this->orders->findForCustomer($orderId, $userId);
    }

    public function cancel(int $userId, int $orderId): Order
    {
        $order = $this->orders->findForCustomer($orderId, $userId);

        if ($order->status !== OrderStatus::PENDING) {
            throw new InvalidOrderTransitionException($order->status, OrderStatus::CANCELLED);
        }

        return DB::transaction(function () use ($order, $userId) {
            foreach ($order->items as $item) {
                $this->stock->restore($item->menu, $item->quantity, $userId, "Batal {$order->order_number}");
            }

            return $this->orders->updateStatus($order, OrderStatus::CANCELLED);
        });
    }

    public function listByStatus(?OrderStatus $status = null): Collection
    {
        return $this->orders->allByStatus($status);
    }

    public function find(int $orderId): Order
    {
        return $this->orders->find($orderId);
    }

    public function confirm(int $orderId, int $cashierId): Order
    {
        $order = $this->orders->find($orderId);

        $this->guardTransition($order, OrderStatus::CONFIRMED);

        return DB::transaction(function () use ($order, $cashierId) {
            $confirmed = $this->orders->updateStatus($order, OrderStatus::CONFIRMED, [
                'confirmed_by' => $cashierId,
                'confirmed_at' => now(),
            ]);

            $this->receipts->issue($confirmed);

            return $confirmed;
        });
    }

    public function complete(int $orderId): Order
    {
        $order = $this->orders->find($orderId);

        $this->guardTransition($order, OrderStatus::COMPLETED);

        return $this->orders->updateStatus($order, OrderStatus::COMPLETED);
    }

    private function guardTransition(Order $order, OrderStatus $target): void
    {
        if (! $order->status->canTransitionTo($target)) {
            throw new InvalidOrderTransitionException($order->status, $target);
        }
    }

    private function buildOrderItems(Cart $cart): array
    {
        return $cart->items->map(fn(CartItem $item) => [
            'menu_id' => $item->menu_id,
            'menu_name' => $item->menu->name,
            'unit_price' => $item->unit_price,
            'quantity' => $item->quantity,
            'removed_ingredients' => $item->removedIngredients->pluck('name')->values()->all(),
        ])->values()->all();
    }

    private function guardAvailable(Menu $menu): void
    {
        if (! $menu->is_available || $menu->trashed()) {
            throw new MenuUnavailableException($menu->id, $menu->name);
        }
    }

    private function generateOrderNumber(): string
    {
        return 'KK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
    }
}
