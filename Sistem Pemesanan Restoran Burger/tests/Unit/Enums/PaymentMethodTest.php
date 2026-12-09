<?php

namespace Tests\Unit\Enums;

use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use PHPUnit\Framework\TestCase;

class PaymentMethodTest extends TestCase
{
    public function test_hanya_transfer_yang_wajib_provider(): void
    {
        $this->assertTrue(PaymentMethod::TRANSFER->requiresProvider());
        $this->assertFalse(PaymentMethod::QRIS->requiresProvider());
    }

    public function test_label_metode_pembayaran(): void
    {
        $this->assertSame('QRIS', PaymentMethod::QRIS->label());
        $this->assertSame('Transfer Bank / E-Wallet', PaymentMethod::TRANSFER->label());
    }

    public function test_label_transfer_provider(): void
    {
        $this->assertSame('GoPay', TransferProvider::GOPAY->label());
        $this->assertSame('DANA', TransferProvider::DANA->label());
        $this->assertSame('ShopeePay', TransferProvider::SHOPEEPAY->label());
    }
}
