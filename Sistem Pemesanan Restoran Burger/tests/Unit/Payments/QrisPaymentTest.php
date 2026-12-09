<?php

namespace Tests\Unit\Payments;

use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\QrisPayment;
use Tests\TestCase;

class QrisPaymentTest extends TestCase
{
    public function test_qris_menghasilkan_payment_lunas_dengan_kode_referensi_order(): void
    {
        $order = new Order(['order_number' => 'KK-20261209-ABCDE', 'total' => 53000]);

        $payment = (new QrisPayment())->process($order, null);

        $this->assertInstanceOf(Payment::class, $payment);
        $this->assertSame(PaymentMethod::QRIS, $payment->method);
        $this->assertNull($payment->transfer_provider);
        $this->assertEquals(53000.0, (float) $payment->amount);
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertSame('QRIS-KK-20261209-ABCDE', $payment->reference_code);
        $this->assertNotNull($payment->paid_at);
    }

    public function test_qris_mengabaikan_provider_yang_dikirim(): void
    {
        $order = new Order(['order_number' => 'KK-1', 'total' => 10000]);

        $payment = (new QrisPayment())->process($order, TransferProvider::GOPAY);

        $this->assertNull($payment->transfer_provider);
    }
}
