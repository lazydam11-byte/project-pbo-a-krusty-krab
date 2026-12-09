<?php

namespace Tests\Unit\Payments;

use App\Contracts\PaymentStrategyInterface;
use App\Enums\PaymentMethod;
use App\Payments\PaymentStrategyResolver;
use App\Payments\QrisPayment;
use App\Payments\TransferPayment;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PaymentStrategyResolverTest extends TestCase
{
    public function test_dua_class_berbeda_mengimplementasikan_interface_yang_sama(): void
    {
        $this->assertInstanceOf(PaymentStrategyInterface::class, new QrisPayment());
        $this->assertInstanceOf(PaymentStrategyInterface::class, new TransferPayment());
    }

    public function test_setiap_strategy_melaporkan_metodenya(): void
    {
        $this->assertSame(PaymentMethod::QRIS, (new QrisPayment())->method());
        $this->assertSame(PaymentMethod::TRANSFER, (new TransferPayment())->method());
    }

    public function test_resolve_mengembalikan_strategy_yang_sesuai(): void
    {
        $resolver = new PaymentStrategyResolver([new QrisPayment(), new TransferPayment()]);

        $this->assertInstanceOf(QrisPayment::class, $resolver->resolve(PaymentMethod::QRIS));
        $this->assertInstanceOf(TransferPayment::class, $resolver->resolve(PaymentMethod::TRANSFER));
    }

    public function test_resolve_metode_yang_belum_didukung_melempar_exception(): void
    {
        $resolver = new PaymentStrategyResolver([new QrisPayment()]);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('transfer');

        $resolver->resolve(PaymentMethod::TRANSFER);
    }
}
