<?php

namespace Tests\Unit\Enums;

use App\Enums\MenuCategory;
use PHPUnit\Framework\TestCase;

class MenuCategoryTest extends TestCase
{
    public function test_hanya_burger_yang_bisa_dikustomisasi(): void
    {
        $this->assertTrue(MenuCategory::BURGER->isCustomizable());
        $this->assertFalse(MenuCategory::BEVERAGE->isCustomizable());
        $this->assertFalse(MenuCategory::SIDEDISH->isCustomizable());
    }

    public function test_label_kategori(): void
    {
        $this->assertSame('Burger', MenuCategory::BURGER->label());
        $this->assertSame('Minuman', MenuCategory::BEVERAGE->label());
        $this->assertSame('Side Dish', MenuCategory::SIDEDISH->label());
    }

    public function test_nilai_all_bukan_kategori_valid(): void
    {
        // Controller menerima ?category=all, tetapi enum mengembalikan null (artinya: semua kategori)
        $this->assertNull(MenuCategory::tryFrom('all'));
        $this->assertSame(MenuCategory::BURGER, MenuCategory::tryFrom('burger'));
    }
}
