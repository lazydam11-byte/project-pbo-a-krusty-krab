<?php

namespace App\Contracts;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function create(array $data, array $items): Order;

    public function find(int $id): Order;

    public function findForCustomer(int $orderId, int $userId): Order;

    public function allByCustomer(int $userId): Collection;

    public function allByStatus(?OrderStatus $status = null): Collection;

    public function updateStatus(Order $order, OrderStatus $status, array $extra = []): Order;

    public function savePayment(Order $order, Payment $payment): Payment;
}
