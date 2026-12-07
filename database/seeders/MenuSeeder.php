<?php

namespace Database\Seeders;

use App\Enums\MenuCategory;
use App\Models\Ingredient;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // Bahan: [nama, bisa dikurangi]
        $ingredientData = [
            ['Roti Bun', false],
            ['Patty', false],
            ['Selada', true],
            ['Tomat', true],
            ['Acar', true],
            ['Bawang Bombay', true],
            ['Saus Krabby', true],
        ];

        $ingredients = [];
        foreach ($ingredientData as [$name, $removable]) {
            $ingredients[] = [Ingredient::create(['name' => $name]), $removable];
        }

        // Menu: [nama, deskripsi, harga, kategori, pakai bahan]
        $menus = [
            ['Krabby Patty', 'Burger Kesukaan Kevin.', 25000, MenuCategory::BURGER, true],
            ['Double Krabby Patty', 'Sama aja, tapi isi 2.', 38000, MenuCategory::BURGER, true],
            ['Triple Krabby Patty', 'Benar, sama aja, tapi isi 3.', 50000, MenuCategory::BURGER, true],
            ['Kelp Fries', 'When yh chat gua dibalas.', 15000, MenuCategory::SIDEDISH, false],
            ['Coral Bits', 'When yh punya someone to nugas.', 18000, MenuCategory::SIDEDISH, false],
            ['Kelp Rings', 'VGA lu RTX berapa bg?', 17000, MenuCategory::SIDEDISH, false],
            ['Kelp Shake', 'Bokobokobo', 18000, MenuCategory::BEVERAGE, false],
            ['Sea Foam Soda', 'Untitled', 12000, MenuCategory::BEVERAGE, false],
            ['Es Teh Anget', 'Untitled', 5000, MenuCategory::BEVERAGE, false],
        ];

        foreach ($menus as [$name, $description, $price, $category, $withIngredients]) {
            $menu = Menu::create([
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'category' => $category,
                'stock' => 50,
                'is_available' => true,
            ]);

            if ($withIngredients) {
                foreach ($ingredients as [$ingredient, $removable]) {
                    $menu->ingredients()->attach($ingredient->id, ['is_removable' => $removable]);
                }
            }
        }
    }
}
