<?php

namespace App\Repositories;

use App\Contracts\StockMovementRepositoryInterface;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;

class EloquentStockMovementRepository extends BaseRepository implements StockMovementRepositoryInterface
{
    public function __construct(StockMovement $model)
    {
        parent::__construct($model);
    }

    public function record(array $data): StockMovement
    {
        return $this->model->newQuery()->create($data);
    }

    public function all(?int $menuId = null): Collection
    {
        return $this->model->newQuery()
            ->with('menu', 'user')
            ->when($menuId, fn($query) => $query->where('menu_id', $menuId))
            ->orderByDesc('id')
            ->get();
    }
}
