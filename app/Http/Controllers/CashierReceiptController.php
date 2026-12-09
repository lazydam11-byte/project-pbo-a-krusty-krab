<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReceiptResource;
use App\Services\ReceiptService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CashierReceiptController extends Controller
{
    public function __construct(private readonly ReceiptService $receiptService) {}

    public function index(): AnonymousResourceCollection
    {
        return ReceiptResource::collection($this->receiptService->all());
    }

    public function show(int $id): ReceiptResource
    {
        return new ReceiptResource($this->receiptService->find($id));
    }
}
