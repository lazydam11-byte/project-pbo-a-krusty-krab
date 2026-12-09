<?php

namespace Tests\Unit\Services;

use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Order;
use App\Payments\PaymentStrategyResolver;
use App\Payments\QrisPayment;
use App\Payments\TransferPayment;
use App\Services\PaymentService;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Hanya menguji jalur yang ditolak sebelum transaksi database dimulai.
 */
class PaymentServiceTest extends TestCase
{
    private MockInterface $orders;

    private PaymentService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orders = Mockery::mock(OrderRepositoryInterface::class);
        $resolver = new PaymentStrategyResolver([new QrisPayment(), new TransferPayment()]);

        $this->service = new PaymentService($this->orders, $resolver);
    }

    public static function statusYangTidakBolehDibayar(): array
    {
        return [
            'paid' => [OrderStatus::PAID],
            'confirmed' => [OrderStatus::CONFIRMED],
            'completed' => [OrderStatus::COMPLETED],
            'cancelled' => [OrderStatus::CANCELLED],
        ];
    }

    #[DataProvider('statusYangTidakBolehDibayar')]
    public function test_order_selain_pending_tidak_bisa_dibayar(OrderStatus $status): void
    {
        $order = new Order(['order_number' => 'KK-1', 'status' => $status, 'total' => 50000]);

        $this->orders->shouldReceive('findForCustomer')->once()->with(5, 1)->andReturn($order);
        $this->orders->shouldNotReceive('savePayment');
        $this->orders->shouldNotReceive('updateStatus');

        try {
            $this->service->pay(1, 5, PaymentMethod::QRIS);
            $this->fail('InvalidOrderTransitionException seharusnya dilempar');
        } catch (InvalidOrderTransitionException $e) {
            $this->assertSame($status, $e->getFrom());
            $this->assertSame(OrderStatus::PAID, $e->getTo());
        }
    }

    public function test_order_milik_orang_lain_tidak_dibayar_karena_repository_menolak(): void
    {
        $this->orders->shouldReceive('findForCustomer')
            ->once()
            ->with(5, 99)
            ->andThrow(new \Illuminate\Database\Eloquent\ModelNotFoundException());
        $this->orders->shouldNotReceive('savePayment');

        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);

        $this->service->pay(99, 5, PaymentMethod::TRANSFER, TransferProvider::DANA);
    }
}
