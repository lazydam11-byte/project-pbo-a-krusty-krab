<?php

namespace App\Payments;

use App\Contracts\PaymentStrategyInterface;
use App\Enums\PaymentMethod;
use InvalidArgumentException;

class PaymentStrategyResolver
{
    public function __construct(private readonly iterable $strategies) {}

    public function resolve(PaymentMethod $method): PaymentStrategyInterface
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->method() === $method) {
                return $strategy;
            }
        }

        throw new InvalidArgumentException("Metode pembayaran {$method->value} belum didukung");
    }
}
