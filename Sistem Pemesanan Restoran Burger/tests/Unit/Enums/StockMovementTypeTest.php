<?php

namespace Tests\Unit\Enums;

use App\Enums\StockMovementType;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class StockMovementTypeTest extends TestCase
{
    public static function signedCases(): array
    {
        return [
            'sale positif jadi negatif' => [StockMovementType::SALE, 5, -5],
            'sale negatif tetap negatif' => [StockMovementType::SALE, -5, -5],
            'restock positif' => [StockMovementType::RESTOCK, 10, 10],
            'restock negatif jadi positif' => [StockMovementType::RESTOCK, -10, 10],
            'return positif' => [StockMovementType::RETURN, 3, 3],
            'adjustment positif apa adanya' => [StockMovementType::ADJUSTMENT, 4, 4],
            'adjustment negatif apa adanya' => [StockMovementType::ADJUSTMENT, -4, -4],
        ];
    }

    #[DataProvider('signedCases')]
    public function test_signed_quantity(StockMovementType $type, int $input, int $expected): void
    {
        $this->assertSame($expected, $type->signedQuantity($input));
    }

    public function test_nilai_enum_sesuai_kolom_database(): void
    {
        $this->assertSame(
            ['restock', 'adjustment', 'sale', 'return'],
            array_map(fn (StockMovementType $t) => $t->value, StockMovementType::cases())
        );
    }
}
