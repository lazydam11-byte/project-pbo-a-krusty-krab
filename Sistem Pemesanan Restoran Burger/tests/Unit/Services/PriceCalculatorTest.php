<?php

namespace Tests\Unit\Services;

use App\Services\PriceCalculator;
use PHPUnit\Framework\TestCase;

class PriceCalculatorTest extends TestCase
{
    private PriceCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PriceCalculator();
    }

    public function test_line_total_dari_angka_dan_string_desimal(): void
    {
        $this->assertEqualsWithDelta(50000.0, $this->calculator->lineTotal(25000, 2), 0.001);
        $this->assertEqualsWithDelta(50000.0, $this->calculator->lineTotal('25000.00', 2), 0.001);
    }

    public function test_line_total_dibulatkan_dua_desimal(): void
    {
        $this->assertEqualsWithDelta(59999.97, $this->calculator->lineTotal(19999.99, 3), 0.001);
    }

    public function test_subtotal_menjumlahkan_semua_baris(): void
    {
        $items = [
            (object) ['unit_price' => '25000.00', 'quantity' => 2],
            (object) ['unit_price' => '15000.00', 'quantity' => 1],
            (object) ['unit_price' => '12000.00', 'quantity' => 3],
        ];

        $this->assertEqualsWithDelta(101000.0, $this->calculator->subtotal($items), 0.001);
    }

    public function test_subtotal_keranjang_kosong_adalah_nol(): void
    {
        $this->assertSame(0.0, $this->calculator->subtotal([]));
    }
}
