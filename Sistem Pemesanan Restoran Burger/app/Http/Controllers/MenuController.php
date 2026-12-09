<?php

namespace App\Http\Controllers;

use App\Enums\MenuCategory;
use App\Http\Resources\MenuResource;
use App\Services\MenuService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'category' => ['nullable', 'in:all,burger,beverage,sidedish'],
        ]);

        $category = MenuCategory::tryFrom((string) $request->query('category'));

        return MenuResource::collection($this->menuService->list($category));
    }

    public function show(int $id): MenuResource
    {
        return new MenuResource($this->menuService->find($id));
    }
}
