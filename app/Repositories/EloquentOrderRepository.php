<?php

namespace App\Repositories;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;

class EloquentOrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function create(array $data, array $items): Order
    {
        $order = $this->model->newQuery()->create($data);
        $order->items()->createMany($items);

        return $order->load('items', 'payment');
    }

    public function find(int $id): Order
    {
        return $this->model->newQuery()
            ->with('items', 'payment', 'customer', 'cashier')
            ->findOrFail($id);
    }


    public function findForCustomer(int $orderId, int $userId): Order
    {
        return $this->model->newQuery()
            ->with('items', 'payment')
            ->where('customer_id', $userId)
            ->findOrFail($orderId);
    }

    public function allByCustomer(int $userId): Collection
    {
        return $this->model->newQuery()
            ->with('items', 'payment')
            ->where('customer_id', $userId)
            ->latest()
            ->get();
    }

    public function allByStatus(?OrderStatus $status = null): Collection
    {
        return $this->model->newQuery()
            ->with('items', 'payment', 'customer', 'cashier')
            ->when($status, fn($query) => $query->where('status', $status->value))
            ->latest()
            ->get();
    }

    public function updateStatus(Order $order, OrderStatus $status, array $extra = []): Order
    {
        $order->update(array_merge(['status' => $status], $extra));

        return $order->load('items', 'payment', 'customer', 'cashier');
    }

    public function savePayment(Order $order, Payment $payment): Payment
    {
        $order->payment()->save($payment);

        return $payment;
    }
}
