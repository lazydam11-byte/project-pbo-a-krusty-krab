<?php

namespace App\Contracts;

use App\Models\Receipt;
use Illuminate\Database\Eloquent\Collection;

interface ReceiptRepositoryInterface
{
    public function create(array $data): Receipt;

    public function find(int $id): Receipt;

    public function findByOrder(int $orderId): ?Receipt;

    public function all(): Collection;

    public function allByCustomer(int $userId): Collection;
}
