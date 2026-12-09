<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService) {}

    public function checkout(Request $request): JsonResponse
    {
        $order = $this->orderService->checkout($request->user()->id);

        return (new OrderResource($order))
            ->additional(['message' => 'Pesanan berhasil dibuat, silakan lakukan pembayaran'])
            ->response()
            ->setStatusCode(201);
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        return OrderResource::collection($this->orderService->listForCustomer($request->user()->id));
    }

    public function show(Request $request, int $id): OrderResource
    {
        return new OrderResource($this->orderService->findForCustomer($request->user()->id, $id));
    }

    public function cancel(Request $request, int $id): OrderResource
    {
        $order = $this->orderService->cancel($request->user()->id, $id);

        return (new OrderResource($order))->additional(['message' => 'Pesanan dibatalkan']);
    }
}
