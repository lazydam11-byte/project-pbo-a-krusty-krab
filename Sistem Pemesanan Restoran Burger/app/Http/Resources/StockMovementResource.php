<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockMovementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'menu' => $this->menu->name,
            'user' => $this->user->name,
            'type' => $this->type->value,
            'quantity' => $this->quantity,
            'stock_after' => $this->stock_after,
            'note' => $this->note,
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}