<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReceiptResource;
use App\Services\ReceiptService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ReceiptController extends Controller
{
    public function __construct(private readonly ReceiptService $receiptService) {}

    public function indexMine(Request $request): AnonymousResourceCollection
    {
        return ReceiptResource::collection($this->receiptService->forCustomer($request->user()->id));
    }

    public function showMine(Request $request, int $orderId): ReceiptResource
    {
        return new ReceiptResource($this->receiptService->forCustomerOrder($request->user()->id, $orderId));
    }
}
