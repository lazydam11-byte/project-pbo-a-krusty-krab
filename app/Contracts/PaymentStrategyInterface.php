<?php

namespace App\Contracts;

use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Models\Order;
use App\Models\Payment;

interface PaymentStrategyInterface
{
    public function method(): PaymentMethod;

    public function process(Order $order, ?TransferProvider $provider): Payment;
}
