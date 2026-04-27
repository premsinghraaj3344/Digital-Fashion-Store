<?php

namespace App\Core\Modules\Feed\Controllers;

use App\Core\Base\BaseController;
use App\Core\Modules\AI\Services\RecommendationService;
use App\Core\Modules\AI\Services\TrendingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeedController extends BaseController
{
    public function __construct(
        private RecommendationService $recommendationService,
        private TrendingService $trendingService,
    ) {}

    /**
     * Personalized feed for authenticated user
     */
    public function index(Request $request): JsonResponse
    {
        $page    = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 20);
        $userId  = $request->user()->id;

        $feed = $this->recommendationService->getPersonalizedFeed($userId, $page, $perPage);

        return $this->success($feed, 'Feed loaded');
    }

    /**
     * Trending products feed
     */
    public function trending(Request $request): JsonResponse
    {
        $limit    = (int) $request->get('limit', 20);
        $trending = $this->trendingService->getTrending($limit);

        return $this->success($trending, 'Trending products');
    }

    /**
     * Viral products
     */
    public function viral(Request $request): JsonResponse
    {
        $limit  = (int) $request->get('limit', 10);
        $viral  = $this->trendingService->detectViral($limit);

        return $this->success($viral, 'Viral products');
    }

    /**
     * Guest/anonymous feed (no personalization)
     */
    public function guest(Request $request): JsonResponse
    {
        $page    = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 20);

        $feed = $this->recommendationService->getPersonalizedFeed(0, $page, $perPage);

        return $this->success($feed, 'Feed loaded');
    }
}
