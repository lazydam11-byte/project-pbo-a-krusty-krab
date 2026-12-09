<?php

namespace Tests\Unit\Enums;

use App\Enums\OrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    public static function validTransitions(): array
    {
        return [
            'pending ke paid' => [OrderStatus::PENDING, OrderStatus::PAID],
            'pending ke cancelled' => [OrderStatus::PENDING, OrderStatus::CANCELLED],
            'paid ke confirmed' => [OrderStatus::PAID, OrderStatus::CONFIRMED],
            'paid ke cancelled' => [OrderStatus::PAID, OrderStatus::CANCELLED],
            'confirmed ke completed' => [OrderStatus::CONFIRMED, OrderStatus::COMPLETED],
        ];
    }

    public static function invalidTransitions(): array
    {
        return [
            'pending ke confirmed' => [OrderStatus::PENDING, OrderStatus::CONFIRMED],
            'pending ke completed' => [OrderStatus::PENDING, OrderStatus::COMPLETED],
            'paid ke pending' => [OrderStatus::PAID, OrderStatus::PENDING],
            'paid ke completed' => [OrderStatus::PAID, OrderStatus::COMPLETED],
            'confirmed ke paid' => [OrderStatus::CONFIRMED, OrderStatus::PAID],
            'confirmed ke cancelled' => [OrderStatus::CONFIRMED, OrderStatus::CANCELLED],
            'completed ke pending' => [OrderStatus::COMPLETED, OrderStatus::PENDING],
            'completed ke cancelled' => [OrderStatus::COMPLETED, OrderStatus::CANCELLED],
            'cancelled ke pending' => [OrderStatus::CANCELLED, OrderStatus::PENDING],
            'cancelled ke paid' => [OrderStatus::CANCELLED, OrderStatus::PAID],
            'pending ke pending' => [OrderStatus::PENDING, OrderStatus::PENDING],
        ];
    }

    #[DataProvider('validTransitions')]
    public function test_transisi_yang_diizinkan(OrderStatus $from, OrderStatus $to): void
    {
        $this->assertTrue($from->canTransitionTo($to));
    }

    #[DataProvider('invalidTransitions')]
    public function test_transisi_yang_tidak_diizinkan(OrderStatus $from, OrderStatus $to): void
    {
        $this->assertFalse($from->canTransitionTo($to));
    }

    public function test_status_akhir_tidak_punya_transisi_lanjutan(): void
    {
        $this->assertSame([], OrderStatus::COMPLETED->allowedTransitions());
        $this->assertSame([], OrderStatus::CANCELLED->allowedTransitions());
    }

    public function test_daftar_transisi_pending(): void
    {
        $this->assertSame(
            [OrderStatus::PAID, OrderStatus::CANCELLED],
            OrderStatus::PENDING->allowedTransitions()
        );
    }

    public function test_setiap_status_punya_label(): void
    {
        foreach (OrderStatus::cases() as $status) {
            $this->assertNotSame('', $status->label());
        }

        $this->assertSame('Menunggu Pembayaran', OrderStatus::PENDING->label());
        $this->assertSame('Dikonfirmasi Kasir', OrderStatus::CONFIRMED->label());
    }

    public function test_konversi_dari_nilai_string(): void
    {
        $this->assertSame(OrderStatus::PAID, OrderStatus::from('paid'));
        $this->assertNull(OrderStatus::tryFrom('tidak-ada'));
    }
}
