<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReceiptResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $order = $this->order;

        return [
            'id' => $this->id,
            'receipt_number' => $this->receipt_number,
            'issued_at' => $this->issued_at->toDateTimeString(),
            'order_number' => $order->order_number,
            'customer' => $order->customer?->name,
            'cashier' => $order->cashier?->name,
            'items' => $order->items->map(fn($item) => [
                'menu_name' => $item->menu_name,
                'unit_price' => (float) $item->unit_price,
                'quantity' => $item->quantity,
                'removed_ingredients' => $item->removed_ingredients ?? [],
                'line_total' => round((float) $item->unit_price * $item->quantity, 2),
            ])->values(),
            'payment' => $order->payment ? new PaymentResource($order->payment) : null,
            'total' => (float) $this->total,
        ];
    }
}
