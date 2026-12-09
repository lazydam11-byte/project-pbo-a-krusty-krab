<?php

namespace App\Http\Controllers;

use App\Enums\StockMovementType;
use App\Http\Resources\ManagerMenuResource;
use App\Http\Resources\StockMovementResource;
use App\Services\MenuService;
use App\Services\StockServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class ManagerStockController extends Controller
{
    public function __construct(
        private readonly MenuService $menuService,
        private readonly StockServices $StockServices
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ManagerMenuResource::collection($this->menuService->list());
    }

    public function movements(Request $request): AnonymousResourceCollection
    {
        $data = $request->validate([
            'menu_id' => ['nullable', 'integer', 'exists:menus,id'],
        ]);

        return StockMovementResource::collection($this->StockServices->history($data['menu_id'] ?? null));
    }

    public function adjust(Request $request, int $id): ManagerMenuResource
    {
        $data = $request->validate([
            'type' => ['required', Rule::in([
                StockMovementType::RESTOCK->value,
                StockMovementType::ADJUSTMENT->value,
            ])],
            'quantity' => ['required', 'integer', 'not_in:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $menu = $this->StockServices->adjust(
            $id,
            StockMovementType::from($data['type']),
            $data['quantity'],
            $request->user()->id,
            $data['note'] ?? null
        );

        return (new ManagerMenuResource($menu))->additional(['message' => 'Stok berhasil diperbarui']);
    }
}
