<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->cartService->summary($request->user()->id)]);
    }

    public function addItem(Request $request): JsonResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer', 'exists:menus,id'],
            'quantity' => ['required', 'integer'],
            'removed_ingredient_ids' => ['sometimes', 'array'],
            'removed_ingredient_ids.*' => ['integer', 'exists:ingredients,id'],
        ]);

        $userId = $request->user()->id;

        $this->cartService->addItem(
            $userId,
            $data['menu_id'],
            $data['quantity'],
            $data['removed_ingredient_ids'] ?? []
        );

        return response()->json([
            'message' => 'Item ditambahkan ke keranjang',
            'data' => $this->cartService->summary($userId),
        ], 201);
    }

    public function updateItem(Request $request, int $itemId): JsonResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer'],
        ]);

        $userId = $request->user()->id;

        $this->cartService->updateQuantity($userId, $itemId, $data['quantity']);

        return response()->json([
            'message' => 'Jumlah item diperbarui',
            'data' => $this->cartService->summary($userId),
        ]);
    }

    public function removeItem(Request $request, int $itemId): JsonResponse
    {
        $userId = $request->user()->id;

        $this->cartService->removeItem($userId, $itemId);

        return response()->json([
            'message' => 'Item dihapus dari keranjang',
            'data' => $this->cartService->summary($userId),
        ]);
    }
}
