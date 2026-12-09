<?php

namespace Tests\Unit\Services;

use App\Contracts\CartRepositoryInterface;
use App\Contracts\OrderRepositoryInterface;
use App\Enums\OrderStatus;
use App\Exceptions\EmptyCartException;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\Cart;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PriceCalculator;
use App\Services\ReceiptService;
use App\Services\StockServices;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Hanya menguji jalur yang ditolak SEBELUM transaksi database dimulai,
 * sehingga test ini tidak membutuhkan database.
 */
class OrderServiceTest extends TestCase
{
    private MockInterface $orders;

    private MockInterface $carts;

    private MockInterface $stock;

    private MockInterface $receipts;

    private OrderService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->orders = Mockery::mock(OrderRepositoryInterface::class);
        $this->carts = Mockery::mock(CartRepositoryInterface::class);
        $this->stock = Mockery::mock(StockServices::class);
        $this->receipts = Mockery::mock(ReceiptService::class);

        $this->service = new OrderService(
            $this->orders,
            $this->carts,
            $this->stock,
            new PriceCalculator(),
            $this->receipts
        );
    }

    private function makeOrder(OrderStatus $status): Order
    {
        return new Order(['order_number' => 'KK-20261209-ABCDE', 'status' => $status, 'total' => 50000]);
    }

    public static function statusSelainPending(): array
    {
        return [
            'paid' => [OrderStatus::PAID],
            'confirmed' => [OrderStatus::CONFIRMED],
            'completed' => [OrderStatus::COMPLETED],
            'cancelled' => [OrderStatus::CANCELLED],
        ];
    }

    public static function statusSelainPaid(): array
    {
        return [
            'pending' => [OrderStatus::PENDING],
            'confirmed' => [OrderStatus::CONFIRMED],
            'completed' => [OrderStatus::COMPLETED],
            'cancelled' => [OrderStatus::CANCELLED],
        ];
    }

    public static function statusSelainConfirmed(): array
    {
        return [
            'pending' => [OrderStatus::PENDING],
            'paid' => [OrderStatus::PAID],
            'completed' => [OrderStatus::COMPLETED],
            'cancelled' => [OrderStatus::CANCELLED],
        ];
    }

    public function test_checkout_keranjang_kosong_ditolak(): void
    {
        $cart = new Cart(['user_id' => 1, 'status' => Cart::STATUS_ACTIVE]);
        $cart->id = 4;
        $cart->setRelation('items', new Collection());

        $this->carts->shouldReceive('findActiveByUser')->once()->with(1)->andReturn($cart);
        $this->orders->shouldNotReceive('create');
        $this->stock->shouldNotReceive('deduct');

        try {
            $this->service->checkout(1);
            $this->fail('EmptyCartException seharusnya dilempar');
        } catch (EmptyCartException $e) {
            $this->assertSame(4, $e->getCartId());
        }
    }

    #[DataProvider('statusSelainPending')]
    public function test_cancel_hanya_boleh_untuk_order_pending(OrderStatus $status): void
    {
        $this->orders->shouldReceive('findForCustomer')->once()->with(5, 1)->andReturn($this->makeOrder($status));
        $this->stock->shouldNotReceive('restore');
        $this->orders->shouldNotReceive('updateStatus');

        try {
            $this->service->cancel(1, 5);
            $this->fail('InvalidOrderTransitionException seharusnya dilempar');
        } catch (InvalidOrderTransitionException $e) {
            $this->assertSame($status, $e->getFrom());
            $this->assertSame(OrderStatus::CANCELLED, $e->getTo());
        }
    }

    #[DataProvider('statusSelainPaid')]
    public function test_confirm_hanya_boleh_untuk_order_paid(OrderStatus $status): void
    {
        $this->orders->shouldReceive('find')->once()->with(5)->andReturn($this->makeOrder($status));
        $this->orders->shouldNotReceive('updateStatus');
        $this->receipts->shouldNotReceive('issue');

        try {
            $this->service->confirm(5, 2);
            $this->fail('InvalidOrderTransitionException seharusnya dilempar');
        } catch (InvalidOrderTransitionException $e) {
            $this->assertSame($status, $e->getFrom());
            $this->assertSame(OrderStatus::CONFIRMED, $e->getTo());
        }
    }

    #[DataProvider('statusSelainConfirmed')]
    public function test_complete_hanya_boleh_untuk_order_confirmed(OrderStatus $status): void
    {
        $this->orders->shouldReceive('find')->once()->with(5)->andReturn($this->makeOrder($status));
        $this->orders->shouldNotReceive('updateStatus');

        try {
            $this->service->complete(5);
            $this->fail('InvalidOrderTransitionException seharusnya dilempar');
        } catch (InvalidOrderTransitionException $e) {
            $this->assertSame($status, $e->getFrom());
            $this->assertSame(OrderStatus::COMPLETED, $e->getTo());
        }
    }

    public function test_list_by_status_meneruskan_filter_ke_repository(): void
    {
        $expected = new Collection();

        $this->orders->shouldReceive('allByStatus')->once()->with(OrderStatus::PAID)->andReturn($expected);

        $this->assertSame($expected, $this->service->listByStatus(OrderStatus::PAID));
    }

    public function test_find_for_customer_meneruskan_id_order_dan_id_user(): void
    {
        $order = $this->makeOrder(OrderStatus::PENDING);

        $this->orders->shouldReceive('findForCustomer')->once()->with(5, 1)->andReturn($order);

        $this->assertSame($order, $this->service->findForCustomer(1, 5));
    }
}
