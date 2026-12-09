<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;

class InvalidOrderTransitionException extends KrustyKrabException
{
    protected int $status = 409;

    public function __construct(
        private readonly OrderStatus $from,
        private readonly OrderStatus $to
    ) {
        parent::__construct("Pesanan berstatus {$from->label()} tidak dapat diubah menjadi {$to->label()}");
        $this->context = ['from' => $from->value, 'to' => $to->value];
    }

    public function getFrom(): OrderStatus
    {
        return $this->from;
    }

    public function getTo(): OrderStatus
    {
        return $this->to;
    }
}
