<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'method' => $this->method->value,
            'method_label' => $this->method->label(),
            'transfer_provider' => $this->transfer_provider?->value,
            'transfer_provider_label' => $this->transfer_provider?->label(),
            'amount' => (float) $this->amount,
            'status' => $this->status,
            'reference_code' => $this->reference_code,
            'paid_at' => $this->paid_at?->toDateTimeString(),
        ];
    }
}
