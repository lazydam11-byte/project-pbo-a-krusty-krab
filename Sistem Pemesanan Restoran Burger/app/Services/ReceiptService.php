<?php

namespace App\Services;

use App\Contracts\OrderRepositoryInterface;
use App\Contracts\ReceiptRepositoryInterface;
use App\Exceptions\ReceiptNotAvailableException;
use App\Models\Order;
use App\Models\Receipt;
use Illuminate\Database\Eloquent\Collection;

class ReceiptService
{
    public function __construct(
        private readonly ReceiptRepositoryInterface $receipts,
        private readonly OrderRepositoryInterface $orders
    ) {}

    public function issue(Order $order): Receipt
    {
        return $this->receipts->create([
            'order_id' => $order->id,
            'receipt_number' => 'RCP-' . now()->format('Ymd') . '-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT),
            'total' => $order->total,
            'issued_at' => now(),
        ]);
    }

    public function forCustomerOrder(int $userId, int $orderId): Receipt
    {
        $order = $this->orders->findForCustomer($orderId, $userId);
        $receipt = $this->receipts->findByOrder($order->id);

        if ($receipt === null) {
            throw new ReceiptNotAvailableException($order->id, $order->status);
        }

        return $receipt;
    }

    public function forCustomer(int $userId): Collection
    {
        return $this->receipts->allByCustomer($userId);
    }

    public function all(): Collection
    {
        return $this->receipts->all();
    }

    public function find(int $id): Receipt
    {
        return $this->receipts->find($id);
    }
}
