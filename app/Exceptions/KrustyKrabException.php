<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

abstract class KrustyKrabException extends Exception
{
    protected int $status = 422;

    protected array $context = [];

    public function getContext(): array
    {
        return $this->context;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'data' => $this->context,
        ], $this->status);
    }
}
