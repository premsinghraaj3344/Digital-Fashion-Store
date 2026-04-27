<?php

namespace App\Providers;

use App\Core\Modules\Auth\Repositories\UserRepository;
use App\Core\Modules\Auth\Services\AuthService;
use App\Core\Modules\AI\Services\RecommendationService;
use App\Core\Modules\AI\Services\TrendingService;
use App\Core\Modules\Order\Repositories\OrderRepository;
use App\Core\Modules\Order\Services\OrderService;
use App\Core\Modules\Payment\Services\EsewaService;
use App\Core\Modules\Product\Repositories\ProductRepository;
use App\Core\Modules\Product\Services\ProductService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Auth
        $this->app->singleton(UserRepository::class);
        $this->app->singleton(AuthService::class);

        // Product
        $this->app->singleton(ProductRepository::class);
        $this->app->singleton(ProductService::class);

        // Order
        $this->app->singleton(OrderRepository::class);
        $this->app->singleton(OrderService::class);

        // Payment
        $this->app->singleton(EsewaService::class);

        // AI
        $this->app->singleton(TrendingService::class);
        $this->app->singleton(RecommendationService::class);
    }

    public function boot(): void
    {
        //
    }
}
