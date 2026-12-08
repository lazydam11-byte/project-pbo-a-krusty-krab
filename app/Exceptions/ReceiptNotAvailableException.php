<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class ReceiptNotAvailableException extends KrustyKrabException
{
    protected int $status = 404;

    public function __construct(
        private readonly int $orderId,
        private readonly OrderStatus $orderStatus
    ) {
        parent::__construct("Receipt belum tersedia, status pesanan saat ini: {$orderStatus->label()}");
        $this->context = ['order_id' => $orderId, 'order_status' => $orderStatus->value];
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getOrderStatus(): OrderStatus
    {
        return $this->orderStatus;
    }
}
