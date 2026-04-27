<?php

namespace App\Core\Modules\AI\Services;

use App\Models\Activity;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TrendingService
{
    private const CACHE_TTL_MINUTES = 30;
    private const TRENDING_WINDOW_HOURS = 48;

    /**
     * Get trending products using time-decay algorithm
     */
    public function getTrending(int $limit = 20): array
    {
        return Cache::remember('trending:products', now()->addMinutes(self::CACHE_TTL_MINUTES), function () use ($limit) {
            return $this->computeTrending($limit);
        });
    }

    /**
     * Compute trending scores for all active products
     */
    public function computeTrending(int $limit = 20): array
    {
        $windowStart = now()->subHours(self::TRENDING_WINDOW_HOURS);

        // Aggregate activity scores within the window
        $activityScores = Activity::where('subject_type', Product::class)
            ->where('created_at', '>=', $windowStart)
            ->select('subject_id', DB::raw('SUM(weight) as total_weight'), DB::raw('MAX(created_at) as last_activity'))
            ->groupBy('subject_id')
            ->get()
            ->keyBy('subject_id');

        $products = Product::active()
            ->whereIn('id', $activityScores->keys())
            ->with(['shop'])
            ->get();

        $scored = $products->map(function ($product) use ($activityScores) {
            $activity = $activityScores[$product->id] ?? null;
            $score    = $activity ? $this->applyTimeDecay(
                (float) $activity->total_weight,
                $activity->last_activity
            ) : 0;

            return ['product' => $product, 'score' => $score];
        });

        $trending = $scored->sortByDesc('score')->take($limit);

        // Update ai_score in DB asynchronously
        foreach ($trending as $item) {
            Product::where('id', $item['product']->id)
                ->update(['ai_score' => $item['score']]);
        }

        return $trending->pluck('product')->values()->toArray();
    }

    /**
     * Time-decay: score = weight / (1 + age_in_hours)^gravity
     * Inspired by Hacker News ranking algorithm
     */
    private function applyTimeDecay(float $weight, string $lastActivity, float $gravity = 1.8): float
    {
        $ageHours = now()->diffInHours($lastActivity);
        return $weight / pow(1 + $ageHours, $gravity);
    }

    /**
     * Detect viral products (sudden spike in activity)
     */
    public function detectViral(int $limit = 10): array
    {
        $recentWindow = now()->subHours(6);
        $baselineWindow = now()->subHours(48);

        $recent = Activity::where('subject_type', Product::class)
            ->where('created_at', '>=', $recentWindow)
            ->select('subject_id', DB::raw('SUM(weight) as score'))
            ->groupBy('subject_id')
            ->pluck('score', 'subject_id');

        $baseline = Activity::where('subject_type', Product::class)
            ->whereBetween('created_at', [$baselineWindow, $recentWindow])
            ->select('subject_id', DB::raw('SUM(weight) as score'))
            ->groupBy('subject_id')
            ->pluck('score', 'subject_id');

        $viral = [];
        foreach ($recent as $productId => $recentScore) {
            $baselineScore = $baseline[$productId] ?? 1;
            $viralRatio    = $recentScore / $baselineScore;

            if ($viralRatio >= 3.0) { // 3x spike = viral
                $viral[$productId] = $viralRatio;
            }
        }

        arsort($viral);
        $viralIds = array_keys(array_slice($viral, 0, $limit, true));

        return Product::whereIn('id', $viralIds)->with(['shop'])->get()->toArray();
    }

    /**
     * Bust trending cache to force recompute
     */
    public function bustCache(): void
    {
        Cache::forget('trending:products');
    }
}
