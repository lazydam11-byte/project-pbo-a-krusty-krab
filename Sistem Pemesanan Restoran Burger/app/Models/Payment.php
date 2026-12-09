<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PAID = 'paid';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'method',
        'transfer_provider',
        'amount',
        'status',
        'reference_code',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'method' => PaymentMethod::class,
            'transfer_provider' => TransferProvider::class,
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
