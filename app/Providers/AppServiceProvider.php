<?php

namespace App\Providers;

use App\Contracts\CartRepositoryInterface;
use App\Contracts\MenuRepositoryInterface;
use App\Repositories\EloquentCartRepository;
use App\Repositories\EloquentMenuRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MenuRepositoryInterface::class, EloquentMenuRepository::class);
        $this->app->bind(CartRepositoryInterface::class, EloquentCartRepository::class);
    }

    public function boot(): void {}
}
