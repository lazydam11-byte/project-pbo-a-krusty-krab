<?php

namespace App\Services;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Payment;
use App\Payments\PaymentStrategyResolver;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly PaymentStrategyResolver $resolver
    ) {}

    public function pay(int $userId, int $orderId, PaymentMethod $method, ?TransferProvider $provider = null): Payment
    {
        $order = $this->orders->findForCustomer($orderId, $userId);

        if (! $order->status->canTransitionTo(OrderStatus::PAID)) {
            throw new InvalidOrderTransitionException($order->status, OrderStatus::PAID);
        }

        $provider = $method->requiresProvider() ? $provider : null;

        return DB::transaction(function () use ($order, $method, $provider) {
            $payment = $this->resolver->resolve($method)->process($order, $provider);

            $this->orders->savePayment($order, $payment);
            $this->orders->updateStatus($order, OrderStatus::PAID);

            return $payment;
        });
    }
}
