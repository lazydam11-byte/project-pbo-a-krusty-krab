<?php

namespace Tests\Unit\Payments;

use App\Enums\PaymentMethod;
use App\Enums\TransferProvider;
use App\Exceptions\PaymentProviderRequiredException;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\TransferPayment;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TransferPaymentTest extends TestCase
{
    public static function providers(): array
    {
        return [
            'gopay' => [TransferProvider::GOPAY, 'GOPAY'],
            'dana' => [TransferProvider::DANA, 'DANA'],
            'shopeepay' => [TransferProvider::SHOPEEPAY, 'SHOPEEPAY'],
        ];
    }

    #[DataProvider('providers')]
    public function test_transfer_dengan_provider_menghasilkan_payment_lunas(TransferProvider $provider, string $code): void
    {
        $order = new Order(['order_number' => 'KK-1', 'total' => 38000]);

        $payment = (new TransferPayment())->process($order, $provider);

        $this->assertSame(PaymentMethod::TRANSFER, $payment->method);
        $this->assertSame($provider, $payment->transfer_provider);
        $this->assertEquals(38000.0, (float) $payment->amount);
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertMatchesRegularExpression('/^TRF-' . $code . '-\d{6}$/', $payment->reference_code);
    }

    public function test_transfer_tanpa_provider_melempar_exception_berisi_metode(): void
    {
        $order = new Order(['order_number' => 'KK-1', 'total' => 38000]);

        try {
            (new TransferPayment())->process($order, null);
            $this->fail('PaymentProviderRequiredException seharusnya dilempar');
        } catch (PaymentProviderRequiredException $e) {
            $this->assertSame(PaymentMethod::TRANSFER, $e->getMethod());
            $this->assertSame(['method' => 'transfer'], $e->getContext());
        }
    }
}
