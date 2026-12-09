<?php

namespace Tests\Unit\Exceptions;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\InvalidIngredientRemovalException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Exceptions\InvalidQuantityException;
use App\Exceptions\KrustyKrabException;
use App\Exceptions\MenuUnavailableException;
use App\Exceptions\PaymentProviderRequiredException;
use App\Exceptions\ReceiptNotAvailableException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class KrustyKrabExceptionTest extends TestCase
{
    /** [exception, status HTTP, konteks yang dibawa] */
    public static function semuaException(): array
    {
        return [
            'keranjang kosong' => [new EmptyCartException(5), 422, ['cart_id' => 5]],
            'stok tidak cukup' => [
                new InsufficientStockException('Coral Bits', 10, 3),
                409,
                ['menu_name' => 'Coral Bits', 'requested' => 10, 'available' => 3],
            ],
            'bahan tidak boleh dikurangi' => [
                new InvalidIngredientRemovalException('Krabby Patty', 'Roti Bun'),
                422,
                ['menu_name' => 'Krabby Patty', 'ingredient_name' => 'Roti Bun'],
            ],
            'transisi status tidak valid' => [
                new InvalidOrderTransitionException(OrderStatus::PAID, OrderStatus::PENDING),
                409,
                ['from' => 'paid', 'to' => 'pending'],
            ],
            'jumlah tidak valid' => [new InvalidQuantityException(0), 422, ['quantity' => 0]],
            'menu tidak tersedia' => [
                new MenuUnavailableException(3, 'Kelp Rings'),
                409,
                ['menu_id' => 3, 'menu_name' => 'Kelp Rings'],
            ],
            'provider wajib' => [
                new PaymentProviderRequiredException(PaymentMethod::TRANSFER),
                422,
                ['method' => 'transfer'],
            ],
            'receipt belum tersedia' => [
                new ReceiptNotAvailableException(7, OrderStatus::PENDING),
                404,
                ['order_id' => 7, 'order_status' => 'pending'],
            ],
        ];
    }

    #[DataProvider('semuaException')]
    public function test_semua_exception_turunan_base_dan_membawa_konteks(KrustyKrabException $e, int $status, array $context): void
    {
        $this->assertSame($context, $e->getContext());
        $this->assertNotSame('', $e->getMessage());
    }

    #[DataProvider('semuaException')]
    public function test_render_menghasilkan_json_dengan_status_yang_benar(KrustyKrabException $e, int $status, array $context): void
    {
        $response = $e->render();

        $this->assertSame($status, $response->getStatusCode());
        $this->assertSame(
            ['message' => $e->getMessage(), 'data' => $context],
            $response->getData(true)
        );
    }

    public function test_insufficient_stock_menyimpan_data_spesifik(): void
    {
        $e = new InsufficientStockException('Coral Bits', 10, 3);

        $this->assertSame('Coral Bits', $e->getMenuName());
        $this->assertSame(10, $e->getRequested());
        $this->assertSame(3, $e->getAvailable());
        $this->assertSame('Stok Coral Bits tidak cukup (diminta 10, tersedia 3)', $e->getMessage());
    }

    public function test_invalid_order_transition_menyimpan_status_asal_dan_tujuan(): void
    {
        $e = new InvalidOrderTransitionException(OrderStatus::PAID, OrderStatus::PENDING);

        $this->assertSame(OrderStatus::PAID, $e->getFrom());
        $this->assertSame(OrderStatus::PENDING, $e->getTo());
        $this->assertStringContainsString('Sudah Dibayar', $e->getMessage());
        $this->assertStringContainsString('Menunggu Pembayaran', $e->getMessage());
    }

    public function test_invalid_quantity_menyimpan_jumlah_yang_ditolak(): void
    {
        $e = new InvalidQuantityException(-2);

        $this->assertSame(-2, $e->getQuantity());
        $this->assertSame('Jumlah pesanan minimal 1, diterima: -2', $e->getMessage());
    }

    public function test_receipt_not_available_menyimpan_status_order(): void
    {
        $e = new ReceiptNotAvailableException(7, OrderStatus::PAID);

        $this->assertSame(7, $e->getOrderId());
        $this->assertSame(OrderStatus::PAID, $e->getOrderStatus());
    }
}
