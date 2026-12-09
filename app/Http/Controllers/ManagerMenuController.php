<?php

namespace App\Http\Controllers;

use App\Enums\MenuCategory;
use App\Http\Resources\ManagerMenuResource;
use App\Services\MenuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManagerMenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:menus,name'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'gt:0'],
            'category' => ['required', Rule::enum(MenuCategory::class)],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'is_available' => ['sometimes', 'boolean'],
            'ingredients' => ['sometimes', 'array'],
            'ingredients.*.id' => ['required', 'integer', 'exists:ingredients,id'],
            'ingredients.*.is_removable' => ['sometimes', 'boolean'],
        ]);

        return (new ManagerMenuResource($this->menuService->create($data)))
            ->additional(['message' => 'Menu berhasil ditambahkan'])
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, int $id): ManagerMenuResource
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:100', Rule::unique('menus', 'name')->ignore($id)],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => ['sometimes', 'numeric', 'gt:0'],
            'category' => ['sometimes', Rule::enum(MenuCategory::class)],
            'is_available' => ['sometimes', 'boolean'],
        ]);

        return (new ManagerMenuResource($this->menuService->update($id, $data)))
            ->additional(['message' => 'Menu berhasil diperbarui']);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->menuService->remove($id);

        return response()->json(['message' => 'Menu berhasil dihapus']);
    }
}