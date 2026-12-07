<?php

namespace App\Payments;

use App\Contracts\PaymentStrategyInterface;
use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Exceptions\PaymentProviderRequiredException;
use App\Models\Order;
use App\Models\Payment;

class TransferPayment implements PaymentStrategyInterface
{
    public function method(): PaymentMethod
    {
        return PaymentMethod::TRANSFER;
    }

    public function process(Order $order, ?TransferProvider $provider): Payment
    {
        if ($provider === null) {
            throw new PaymentProviderRequiredException($this->method());
        }

        return new Payment([
            'method' => PaymentMethod::TRANSFER,
            'transfer_provider' => $provider,
            'amount' => $order->total,
            'status' => Payment::STATUS_PAID,
            'reference_code' => 'TRF-' . strtoupper($provider->value) . '-' . random_int(100000, 999999),
            'paid_at' => now(),
        ]);
    }
}
