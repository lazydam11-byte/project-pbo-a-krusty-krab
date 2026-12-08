<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class CashierOrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'status' => ['nullable', Rule::enum(OrderStatus::class)],
        ]);

        $status = OrderStatus::tryFrom((string) $request->query('status'));

        return OrderResource::collection($this->orderService->listByStatus($status));
    }

    public function show(int $id): OrderResource
    {
        return new OrderResource($this->orderService->find($id));
    }

    public function confirm(Request $request, int $id): OrderResource
    {
        $order = $this->orderService->confirm($id, $request->user()->id);

        return (new OrderResource($order))->additional(['message' => 'Pesanan dikonfirmasi dan receipt diterbitkan']);
    }

    public function complete(int $id): OrderResource
    {
        return (new OrderResource($this->orderService->complete($id)))
            ->additional(['message' => 'Pesanan selesai']);
    }
}
