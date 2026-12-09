<?php

namespace App\Contracts;

use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Collection;

interface StockMovementRepositoryInterface
{
    public function record(array $data): StockMovement;

    public function all(?int $menuId = null): Collection;
}
