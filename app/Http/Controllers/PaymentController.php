<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly OrderService $orderService
    ) {}

    public function pay(Request $request, int $id): OrderResource
    {
        $data = $request->validate([
            'method' => ['required', Rule::enum(PaymentMethod::class)],
            'transfer_provider' => ['nullable', Rule::enum(TransferProvider::class)],
        ]);

        $userId = $request->user()->id;

        $this->paymentService->pay(
            $userId,
            $id,
            PaymentMethod::from($data['method']),
            isset($data['transfer_provider']) ? TransferProvider::from($data['transfer_provider']) : null
        );

        return (new OrderResource($this->orderService->findForCustomer($userId, $id)))
            ->additional(['message' => 'Pembayaran berhasil']);
    }
}
