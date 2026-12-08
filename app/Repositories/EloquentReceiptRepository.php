<?php

namespace App\Repositories;

use App\Contracts\ReceiptRepositoryInterface;
use App\Models\Receipt;
use Illuminate\Database\Eloquent\Collection;

class EloquentReceiptRepository extends BaseRepository implements ReceiptRepositoryInterface
{
    private const WITH = ['order.items', 'order.payment', 'order.customer', 'order.cashier'];

    public function __construct(Receipt $model)
    {
        parent::__construct($model);
    }

    public function create(array $data): Receipt
    {
        $receipt = $this->model->newQuery()->create($data);

        return $receipt->load(self::WITH);
    }

    public function find(int $id): Receipt
    {
        return $this->model->newQuery()->with(self::WITH)->findOrFail($id);
    }

    public function findByOrder(int $orderId): ?Receipt
    {
        return $this->model->newQuery()->with(self::WITH)->where('order_id', $orderId)->first();
    }

    public function all(): Collection
    {
        return $this->model->newQuery()->with(self::WITH)->orderByDesc('id')->get();
    }

    public function allByCustomer(int $userId): Collection
    {
        return $this->model->newQuery()
            ->with(self::WITH)
            ->whereHas('order', fn($query) => $query->where('customer_id', $userId))
            ->orderByDesc('id')
            ->get();
    }
}
