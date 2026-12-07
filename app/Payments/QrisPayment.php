<?php

namespace App\Payments;

use App\Contracts\PaymentStrategyInterface;
use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Models\Order;
use App\Models\Payment;

class QrisPayment implements PaymentStrategyInterface
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::QRIS;
    }

    public function process(Order $order, ?TransferProvider $provider): Payment
    {
        return new Payment([
            'method' => PaymentMethod::QRIS,
            'transfer_provider' => null,
            'amount' => $order->total,
            'status' => Payment::STATUS_PAID,
            'reference_code' => 'QRIS-' . $order->order_number,
            'paid_at' => now(),
        ]);
    }
}
