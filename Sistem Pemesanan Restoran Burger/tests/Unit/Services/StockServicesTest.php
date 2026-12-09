<?php

namespace Tests\Unit\Services;

use App\Contracts\MenuRepositoryInterface;
use App\Contracts\StockMovementRepositoryInterface;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Menu;
use App\Models\StockMovement;
use App\Services\StockServices;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class StockServicesTest extends TestCase
{
    private MockInterface $menus;

    private MockInterface $movements;

    private StockServices $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->menus = Mockery::mock(MenuRepositoryInterface::class);
        $this->movements = Mockery::mock(StockMovementRepositoryInterface::class);
        $this->service = new StockServices($this->menus, $this->movements);
    }

    private function makeMenu(int $stock, int $id = 1, string $name = 'Krabby Patty'): Menu
    {
        $menu = new Menu(['name' => $name, 'stock' => $stock]);
        $menu->id = $id;

        return $menu;
    }

    public function test_deduct_mengurangi_stok_dan_mencatat_pergerakan_sale(): void
    {
        $menu = $this->makeMenu(10);

        $this->menus->shouldReceive('updateStock')->once()->with($menu, 7);
        $this->movements->shouldReceive('record')->once()->andReturn(new StockMovement())->with(Mockery::on(
            fn (array $d) => $d['menu_id'] === 1
                && $d['user_id'] === 9
                && $d['type'] === StockMovementType::SALE
                && $d['quantity'] === -3
                && $d['stock_after'] === 7
                && $d['note'] === 'Order KK-1'
        ));

        $this->service->deduct($menu, 3, 9, 'Order KK-1');
    }

    public function test_deduct_gagal_bila_stok_tidak_cukup_dan_tidak_mengubah_data(): void
    {
        $menu = $this->makeMenu(2, 1, 'Coral Bits');

        $this->menus->shouldNotReceive('updateStock');
        $this->movements->shouldNotReceive('record');

        try {
            $this->service->deduct($menu, 5, 9);
            $this->fail('InsufficientStockException seharusnya dilempar');
        } catch (InsufficientStockException $e) {
            $this->assertSame('Coral Bits', $e->getMenuName());
            $this->assertSame(5, $e->getRequested());
            $this->assertSame(2, $e->getAvailable());
        }
    }

    public function test_deduct_tepat_sebesar_stok_diperbolehkan(): void
    {
        $menu = $this->makeMenu(4);

        $this->menus->shouldReceive('updateStock')->once()->with($menu, 0);
        $this->movements->shouldReceive('record')->once()->andReturn(new StockMovement());

        $this->service->deduct($menu, 4, 9);

        $this->addToAssertionCount(1);
    }

    public function test_restore_menambah_stok_dengan_tipe_return(): void
    {
        $menu = $this->makeMenu(10);

        $this->menus->shouldReceive('updateStock')->once()->with($menu, 12);
        $this->movements->shouldReceive('record')->once()->andReturn(new StockMovement())->with(Mockery::on(
            fn (array $d) => $d['type'] === StockMovementType::RETURN
                && $d['quantity'] === 2
                && $d['stock_after'] === 12
        ));

        $this->service->restore($menu, 2, 9, 'Batal KK-1');
    }

    public function test_adjust_restock_menambah_stok_dan_mengembalikan_menu(): void
    {
        $menu = $this->makeMenu(10);

        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);
        $this->menus->shouldReceive('updateStock')->once()->with($menu, 35);
        $this->movements->shouldReceive('record')->once()->andReturn(new StockMovement())->with(Mockery::on(
            fn (array $d) => $d['type'] === StockMovementType::RESTOCK
                && $d['quantity'] === 25
                && $d['stock_after'] === 35
        ));

        $result = $this->service->adjust(1, StockMovementType::RESTOCK, 25, 3, 'Restock mingguan');

        $this->assertSame($menu, $result);
    }

    public function test_adjust_negatif_dalam_batas_stok_berhasil(): void
    {
        $menu = $this->makeMenu(10);

        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);
        $this->menus->shouldReceive('updateStock')->once()->with($menu, 7);
        $this->movements->shouldReceive('record')->once()->andReturn(new StockMovement())->with(Mockery::on(
            fn (array $d) => $d['type'] === StockMovementType::ADJUSTMENT
                && $d['quantity'] === -3
                && $d['stock_after'] === 7
        ));

        $this->service->adjust(1, StockMovementType::ADJUSTMENT, -3, 3);

        $this->addToAssertionCount(1);
    }

    public function test_adjust_yang_membuat_stok_minus_ditolak(): void
    {
        $menu = $this->makeMenu(4, 1, 'Kelp Fries');

        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);
        $this->menus->shouldNotReceive('updateStock');
        $this->movements->shouldNotReceive('record');

        try {
            $this->service->adjust(1, StockMovementType::ADJUSTMENT, -5, 3);
            $this->fail('InsufficientStockException seharusnya dilempar');
        } catch (InsufficientStockException $e) {
            $this->assertSame(5, $e->getRequested());
            $this->assertSame(4, $e->getAvailable());
        }
    }

    public function test_adjust_dengan_tipe_sale_atau_return_ditolak(): void
    {
        $this->menus->shouldNotReceive('find');

        $this->expectException(InvalidArgumentException::class);

        $this->service->adjust(1, StockMovementType::SALE, 1, 3);
    }

    public function test_history_meneruskan_filter_menu_ke_repository(): void
    {
        $expected = new Collection();

        $this->movements->shouldReceive('all')->once()->with(2)->andReturn($expected);

        $this->assertSame($expected, $this->service->history(2));
    }
}
