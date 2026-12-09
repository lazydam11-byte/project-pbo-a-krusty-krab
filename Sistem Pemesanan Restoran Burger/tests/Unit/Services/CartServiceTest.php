<?php

namespace Tests\Unit\Services;

use App\Contracts\CartRepositoryInterface;
use App\Contracts\MenuRepositoryInterface;
use App\Exceptions\InvalidIngredientRemovalException;
use App\Exceptions\InvalidQuantityException;
use App\Exceptions\MenuUnavailableException;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Ingredient;
use App\Models\Menu;
use App\Services\CartService;
use App\Services\PriceCalculator;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CartServiceTest extends TestCase
{
    private const USER_ID = 10;

    private MockInterface $carts;

    private MockInterface $menus;

    private CartService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->carts = Mockery::mock(CartRepositoryInterface::class);
        $this->menus = Mockery::mock(MenuRepositoryInterface::class);
        $this->service = new CartService($this->carts, $this->menus, new PriceCalculator());
    }

    private function makeIngredient(int $id, string $name, bool $removable): Ingredient
    {
        $ingredient = new Ingredient(['name' => $name]);
        $ingredient->id = $id;
        $ingredient->setRelation('pivot', (object) ['is_removable' => $removable]);

        return $ingredient;
    }

    private function makeMenu(bool $available = true, array $ingredients = []): Menu
    {
        $menu = new Menu([
            'name' => 'Krabby Patty',
            'price' => 25000,
            'is_available' => $available,
            'stock' => 50,
        ]);
        $menu->id = 1;
        $menu->setRelation('ingredients', new Collection($ingredients));

        return $menu;
    }

    private function makeCart(int $id = 77): Cart
    {
        $cart = new Cart(['user_id' => self::USER_ID, 'status' => Cart::STATUS_ACTIVE]);
        $cart->id = $id;
        $cart->setRelation('items', new Collection());

        return $cart;
    }

    public static function jumlahTidakValid(): array
    {
        return [[0], [-1], [-10]];
    }

    #[DataProvider('jumlahTidakValid')]
    public function test_add_item_dengan_jumlah_kurang_dari_satu_ditolak(int $quantity): void
    {
        $this->menus->shouldNotReceive('find');
        $this->carts->shouldNotReceive('findActiveByUser');

        try {
            $this->service->addItem(self::USER_ID, 1, $quantity);
            $this->fail('InvalidQuantityException seharusnya dilempar');
        } catch (InvalidQuantityException $e) {
            $this->assertSame($quantity, $e->getQuantity());
        }
    }

    public function test_add_item_menu_tidak_tersedia_ditolak(): void
    {
        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($this->makeMenu(false));
        $this->carts->shouldNotReceive('addItem');

        $this->expectException(MenuUnavailableException::class);

        $this->service->addItem(self::USER_ID, 1, 1);
    }

    public function test_add_item_bahan_wajib_tidak_boleh_dikurangi(): void
    {
        $menu = $this->makeMenu(true, [
            $this->makeIngredient(1, 'Roti Bun', false),
            $this->makeIngredient(3, 'Selada', true),
        ]);
        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);
        $this->carts->shouldNotReceive('addItem');

        try {
            $this->service->addItem(self::USER_ID, 1, 1, [1]);
            $this->fail('InvalidIngredientRemovalException seharusnya dilempar');
        } catch (InvalidIngredientRemovalException $e) {
            $this->assertSame('Krabby Patty', $e->getMenuName());
            $this->assertSame('Roti Bun', $e->getIngredientName());
        }
    }

    public function test_add_item_bahan_yang_bukan_milik_menu_ditolak(): void
    {
        $menu = $this->makeMenu(true, [$this->makeIngredient(3, 'Selada', true)]);
        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);

        try {
            $this->service->addItem(self::USER_ID, 1, 1, [99]);
            $this->fail('InvalidIngredientRemovalException seharusnya dilempar');
        } catch (InvalidIngredientRemovalException $e) {
            $this->assertSame('ID 99', $e->getIngredientName());
        }
    }

    public function test_add_item_baru_menormalkan_id_bahan_unik_dan_terurut(): void
    {
        $menu = $this->makeMenu(true, [
            $this->makeIngredient(3, 'Selada', true),
            $this->makeIngredient(4, 'Tomat', true),
        ]);
        $cart = $this->makeCart();
        $created = new CartItem(['quantity' => 2]);

        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);
        $this->carts->shouldReceive('findActiveByUser')->once()->with(self::USER_ID)->andReturn($cart);
        $this->carts->shouldReceive('findMatchingItem')->once()->with($cart, 1, [3, 4])->andReturn(null);
        $this->carts->shouldReceive('addItem')->once()->with($cart, [
            'menu_id' => 1,
            'quantity' => 2,
            'unit_price' => $menu->price,
            'removed_ingredient_ids' => [3, 4],
        ])->andReturn($created);

        // Dikirim tidak berurutan dan ada duplikat: [4, 3, 3]
        $result = $this->service->addItem(self::USER_ID, 1, 2, [4, 3, 3]);

        $this->assertSame($created, $result);
    }

    public function test_add_item_yang_sama_digabung_dengan_menambah_jumlah(): void
    {
        $menu = $this->makeMenu();
        $cart = $this->makeCart();
        $existing = new CartItem(['quantity' => 2]);
        $updated = new CartItem(['quantity' => 5]);

        $this->menus->shouldReceive('find')->once()->with(1)->andReturn($menu);
        $this->carts->shouldReceive('findActiveByUser')->once()->with(self::USER_ID)->andReturn($cart);
        $this->carts->shouldReceive('findMatchingItem')->once()->with($cart, 1, [])->andReturn($existing);
        $this->carts->shouldReceive('updateItemQuantity')->once()->with($existing, 5)->andReturn($updated);
        $this->carts->shouldNotReceive('addItem');

        $this->assertSame($updated, $this->service->addItem(self::USER_ID, 1, 3));
    }

    #[DataProvider('jumlahTidakValid')]
    public function test_update_quantity_dengan_jumlah_tidak_valid_ditolak(int $quantity): void
    {
        $this->carts->shouldNotReceive('findActiveByUser');

        $this->expectException(InvalidQuantityException::class);

        $this->service->updateQuantity(self::USER_ID, 3, $quantity);
    }

    public function test_update_quantity_valid_meneruskan_ke_repository(): void
    {
        $cart = $this->makeCart();
        $item = new CartItem(['quantity' => 1]);

        $this->carts->shouldReceive('findActiveByUser')->once()->with(self::USER_ID)->andReturn($cart);
        $this->carts->shouldReceive('findItem')->once()->with($cart, 3)->andReturn($item);
        $this->carts->shouldReceive('updateItemQuantity')->once()->with($item, 4)->andReturn($item);

        $this->assertSame($item, $this->service->updateQuantity(self::USER_ID, 3, 4));
    }

    public function test_remove_item_menghapus_item_milik_keranjang_aktif(): void
    {
        $cart = $this->makeCart();
        $item = new CartItem(['quantity' => 1]);

        $this->carts->shouldReceive('findActiveByUser')->once()->with(self::USER_ID)->andReturn($cart);
        $this->carts->shouldReceive('findItem')->once()->with($cart, 3)->andReturn($item);
        $this->carts->shouldReceive('removeItem')->once()->with($item);

        $this->service->removeItem(self::USER_ID, 3);

        $this->addToAssertionCount(1);
    }

    public function test_summary_keranjang_kosong(): void
    {
        $cart = $this->makeCart(77);

        $this->carts->shouldReceive('findActiveByUser')->once()->with(self::USER_ID)->andReturn($cart);

        $this->assertSame([
            'cart_id' => 77,
            'items' => [],
            'total_quantity' => 0,
            'subtotal' => 0.0,
        ], $this->service->summary(self::USER_ID));
    }
}
