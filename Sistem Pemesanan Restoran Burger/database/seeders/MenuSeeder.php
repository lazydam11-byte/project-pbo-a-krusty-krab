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

        // Menu: [nama, deskripsi, harga, kategori, pakai bahan] -> Total 20 menu
        $menus = [
            ['Krabby Patty', 'Burger legendaris Krusty Krab dengan resep rahasia.', 25000, MenuCategory::BURGER, true],
            ['Double Krabby Patty', 'Krabby Patty dengan dua lapis patty.', 38000, MenuCategory::BURGER, true],
            ['Triple Krabby Patty', 'Tiga lapis patty untuk perut Bikini Bottom.', 50000, MenuCategory::BURGER, true],
            ['Kelp Fries', 'Kentang goreng rumput laut renyah.', 15000, MenuCategory::SIDEDISH, false],
            ['Coral Bits', 'Camilan karang gurih.', 18000, MenuCategory::SIDEDISH, false],
            ['Kelp Rings', 'Onion ring versi rumput laut.', 17000, MenuCategory::SIDEDISH, false],
            ['Cheese Slice', 'Tambahan keju untuk burger.', 5000, MenuCategory::SIDEDISH, false],
            ['Kelp Shake', 'Milkshake rumput laut segar.', 18000, MenuCategory::BEVERAGE, false],
            ['Sea Foam Soda', 'Soda berbusa khas laut.', 12000, MenuCategory::BEVERAGE, false],
            ['Bikini Bottom Iced Tea', 'Teh dingin menyegarkan.', 10000, MenuCategory::BEVERAGE, false],
            ['Classic Beef Burger', 'Burger daging sapi panggang dengan selada dan saus gurih.', 27000, MenuCategory::BURGER, true],
            ['Smoky Bacon Burger', 'Burger sapi dengan daging asap dan keju leleh.', 34000, MenuCategory::BURGER, true],
            ['Crispy Chicken Burger', 'Burger ayam krispi dengan saus mayo bawang.', 24000, MenuCategory::BURGER, true],
            ['Mushroom Melt Burger', 'Burger dengan tumisan jamur dan keju gurih.', 31000, MenuCategory::BURGER, true],
            ['Cheesy Potato Wedges', 'Potongan kentang berbumbu dengan cocolan keju.', 16000, MenuCategory::SIDEDISH, false],
            ['Garlic Bread Bites', 'Potongan roti panggang dengan mentega bawang putih.', 14000, MenuCategory::SIDEDISH, false],
            ['Spicy Chicken Wings', 'Sayap ayam goreng pedas manis.', 22000, MenuCategory::SIDEDISH, false],
            ['Lemon Mint Cooler', 'Minuman segar perpaduan lemon dan daun mint.', 13000, MenuCategory::BEVERAGE, false],
            ['Caramel Macchiato Ice', 'Kopi susu dingin dengan sentuhan karamel.', 19000, MenuCategory::BEVERAGE, false],
            ['Sparkling Lychee Tea', 'Teh leci dingin dengan sensasi soda ringan.', 15000, MenuCategory::BEVERAGE, false],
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
