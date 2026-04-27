<?php

namespace App\Jobs;

use App\Core\Modules\AI\Services\TrendingService;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ScoreProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;

    public function __construct(private int $productId) {}

    public function handle(TrendingService $trendingService): void
    {
        $product = Product::find($this->productId);
        if (!$product) return;

        // Recompute trending scores and bust cache
        $trendingService->bustCache();
        $trendingService->computeTrending();
    }
}
