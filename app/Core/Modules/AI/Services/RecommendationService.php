<?php

namespace App\Core\Modules\AI\Services;

use App\Models\Activity;
use App\Models\FeedCache;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class RecommendationService
{
    // Feed ranking weights
    private const ENGAGEMENT_WEIGHT = 0.4;
    private const RECENCY_WEIGHT    = 0.3;
    private const RELEVANCE_WEIGHT  = 0.3;

    // Time decay half-life in hours
    private const DECAY_HALF_LIFE = 24;

    public function __construct(private TrendingService $trendingService) {}

    /**
     * Get personalized feed for a user
     */
    public function getPersonalizedFeed(int $userId, int $page = 1, int $perPage = 20): array
    {
        $cacheKey = "feed:user:{$userId}:page:{$page}";

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($userId, $page, $perPage) {
            $productIds = $this->getPersonalizedProductIds($userId);

            if (empty($productIds)) {
                return $this->getDefaultFeed($page, $perPage);
            }

            $offset   = ($page - 1) * $perPage;
            $pageIds  = array_slice($productIds, $offset, $perPage);

            $products = Product::whereIn('id', $pageIds)
                ->with(['shop', 'variants'])
                ->active()
                ->get()
                ->sortBy(fn($p) => array_search($p->id, $pageIds))
                ->values();

            return [
                'products'    => $products,
                'total'       => count($productIds),
                'page'        => $page,
                'per_page'    => $perPage,
                'has_more'    => ($offset + $perPage) < count($productIds),
            ];
        });
    }

    /**
     * Get ranked product IDs for a user based on their activity
     */
    private function getPersonalizedProductIds(int $userId): array
    {
        // Get user's activity-based category preferences
        $preferences = $this->getUserPreferences($userId);

        // Get candidate products
        $candidates = Product::active()
            ->with(['shop'])
            ->when(!empty($preferences['categories']), function ($q) use ($preferences) {
                $q->whereIn('category', $preferences['categories']);
            })
            ->limit(200)
            ->get();

        // Score each product
        $scored = $candidates->map(function ($product) use ($userId, $preferences) {
            $score = $this->scoreProduct($product, $userId, $preferences);
            return ['id' => $product->id, 'score' => $score];
        });

        return $scored
            ->sortByDesc('score')
            ->pluck('id')
            ->toArray();
    }

    /**
     * Score = (engagement * weight) + recency + relevance
     */
    public function scoreProduct(Product $product, int $userId, array $preferences = []): float
    {
        $engagementScore = $this->calculateEngagementScore($product);
        $recencyScore    = $this->calculateRecencyScore($product);
        $relevanceScore  = $this->calculateRelevanceScore($product, $preferences);

        return (
            ($engagementScore * self::ENGAGEMENT_WEIGHT) +
            ($recencyScore    * self::RECENCY_WEIGHT) +
            ($relevanceScore  * self::RELEVANCE_WEIGHT)
        );
    }

    /**
     * Engagement score based on likes, views, purchases
     */
    private function calculateEngagementScore(Product $product): float
    {
        $views     = $product->view_count ?? 0;
        $likes     = $product->like_count ?? 0;
        $purchases = $product->purchase_count ?? 0;

        // Weighted engagement
        $raw = ($views * 1.0) + ($likes * 2.0) + ($purchases * 10.0);

        // Normalize to 0-100
        return min(100, log1p($raw) * 10);
    }

    /**
     * Recency score with time decay
     */
    private function calculateRecencyScore(Product $product): float
    {
        $ageHours = $product->created_at->diffInHours(now());
        $halfLife = self::DECAY_HALF_LIFE;

        // Exponential decay: score = 100 * 0.5^(age/halfLife)
        return 100 * pow(0.5, $ageHours / $halfLife);
    }

    /**
     * Relevance score based on user preferences
     */
    private function calculateRelevanceScore(Product $product, array $preferences): float
    {
        if (empty($preferences['categories'])) {
            return 50.0; // Neutral score
        }

        $categoryIndex = array_search($product->category, $preferences['categories']);

        if ($categoryIndex === false) {
            return 20.0;
        }

        // Higher score for more preferred categories
        $totalCategories = count($preferences['categories']);
        return 100 * (1 - ($categoryIndex / $totalCategories));
    }

    /**
     * Get user preferences from activity history
     */
    public function getUserPreferences(int $userId): array
    {
        $cacheKey = "user:preferences:{$userId}";

        return Cache::remember($cacheKey, now()->addHours(1), function () use ($userId) {
            $activities = Activity::where('user_id', $userId)
                ->where('subject_type', Product::class)
                ->where('created_at', '>=', now()->subDays(30))
                ->with('subject')
                ->get();

            $categoryScores = [];

            foreach ($activities as $activity) {
                $product = $activity->subject;
                if (!$product) continue;

                $category = $product->category;
                $weight   = Activity::$weights[$activity->action] ?? 1.0;

                $categoryScores[$category] = ($categoryScores[$category] ?? 0) + $weight;
            }

            arsort($categoryScores);

            return [
                'categories'      => array_keys($categoryScores),
                'category_scores' => $categoryScores,
            ];
        });
    }

    /**
     * Default feed for new/anonymous users
     */
    private function getDefaultFeed(int $page, int $perPage): array
    {
        $products = Product::active()
            ->with(['shop', 'variants'])
            ->orderByDesc('ai_score')
            ->paginate($perPage, ['*'], 'page', $page);

        return [
            'products' => $products->items(),
            'total'    => $products->total(),
            'page'     => $page,
            'per_page' => $perPage,
            'has_more' => $products->hasMorePages(),
        ];
    }

    /**
     * Invalidate user feed cache
     */
    public function invalidateUserFeed(int $userId): void
    {
        Cache::forget("user:preferences:{$userId}");
        // Clear all pages
        for ($i = 1; $i <= 10; $i++) {
            Cache::forget("feed:user:{$userId}:page:{$i}");
        }
    }
}
