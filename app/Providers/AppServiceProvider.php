<?php

namespace App\Providers;

use App\Contracts\ReceiptRepositoryInterface;
use App\Repositories\EloquentReceiptRepository;
use App\Contracts\CartRepositoryInterface;
use App\Contracts\MenuRepositoryInterface;
use App\Contracts\OrderRepositoryInterface;
use App\Contracts\StockMovementRepositoryInterface;
use App\Payments\PaymentStrategyResolver;
use App\Payments\QrisPayment;
use App\Payments\TransferPayment;
use App\Repositories\EloquentCartRepository;
use App\Repositories\EloquentMenuRepository;
use App\Repositories\EloquentOrderRepository;
use App\Repositories\EloquentStockMovementRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MenuRepositoryInterface::class, EloquentMenuRepository::class);
        $this->app->bind(CartRepositoryInterface::class, EloquentCartRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
        $this->app->bind(StockMovementRepositoryInterface::class, EloquentStockMovementRepository::class);
        $this->app->bind(ReceiptRepositoryInterface::class, EloquentReceiptRepository::class);

        $this->app->singleton(PaymentStrategyResolver::class, fn($app) => new PaymentStrategyResolver([
            $app->make(QrisPayment::class),
            $app->make(TransferPayment::class),
        ]));
    }

    public function boot(): void {}
}
