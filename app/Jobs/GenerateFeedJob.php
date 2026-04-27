<?php

namespace App\Jobs;

use App\Core\Modules\AI\Services\RecommendationService;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateFeedJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 2;
    public int $timeout = 120;

    public function __construct(private int $userId) {}

    public function handle(RecommendationService $recommendationService): void
    {
        $user = User::find($this->userId);
        if (!$user) return;

        // Invalidate and pre-warm feed cache
        $recommendationService->invalidateUserFeed($this->userId);
        $recommendationService->getPersonalizedFeed($this->userId, 1, 20);
        $recommendationService->getPersonalizedFeed($this->userId, 2, 20);
    }
}
