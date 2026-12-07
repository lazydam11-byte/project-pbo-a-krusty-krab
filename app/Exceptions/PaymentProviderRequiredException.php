<?php

namespace App\Exceptions;

use App\Enums\PaymentMethod;

class PaymentProviderRequiredException extends KrustyKrabException
{
    public function __construct(private readonly PaymentMethod $method)
    {
        parent::__construct("Metode {$method->label()} wajib memilih provider (gopay, dana, atau shopeepay)");
        $this->context = ['method' => $method->value];
    }

    public function getMethod(): PaymentMethod
    {
        return $this->method;
    }
}
