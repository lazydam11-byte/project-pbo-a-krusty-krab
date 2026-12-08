<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'total' => (float) $this->total,
            'customer' => $this->whenLoaded('customer', fn() => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
            ]),
            'cashier' => $this->whenLoaded('cashier', fn() => $this->cashier?->name),
            'items' => $this->items->map(fn($item) => [
                'menu_id' => $item->menu_id,
                'menu_name' => $item->menu_name,
                'unit_price' => (float) $item->unit_price,
                'quantity' => $item->quantity,
                'removed_ingredients' => $item->removed_ingredients ?? [],
                'line_total' => round((float) $item->unit_price * $item->quantity, 2),
            ])->values(),
            'payment' => $this->payment ? new PaymentResource($this->payment) : null,
            'confirmed_at' => $this->confirmed_at?->toDateTimeString(),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
