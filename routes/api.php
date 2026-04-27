<?php

use App\Core\Modules\Auth\Controllers\AuthController;
use App\Core\Modules\Feed\Controllers\FeedController;
use App\Core\Modules\Order\Controllers\OrderController;
use App\Core\Modules\Payment\Controllers\PaymentController;
use App\Core\Modules\Product\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — /api/v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ── Auth ──────────────────────────────────────────────────────────────
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login',    [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout',         [AuthController::class, 'logout']);
            Route::get('me',              [AuthController::class, 'me']);
            Route::post('refresh',        [AuthController::class, 'refresh']);
            Route::put('profile',         [AuthController::class, 'updateProfile']);
        });
    });

    // ── Feed ──────────────────────────────────────────────────────────────
    Route::prefix('feed')->group(function () {
        Route::get('guest',    [FeedController::class, 'guest']);
        Route::get('trending', [FeedController::class, 'trending']);
        Route::get('viral',    [FeedController::class, 'viral']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('/', [FeedController::class, 'index']);
        });
    });

    // ── Products ──────────────────────────────────────────────────────────
    Route::prefix('products')->group(function () {
        Route::get('/',           [ProductController::class, 'index']);
        Route::get('trending',    [ProductController::class, 'trending']);
        Route::get('{id}',        [ProductController::class, 'show']);
        Route::get('shop/{shopId}', [ProductController::class, 'byShop']);

        Route::middleware(['auth:sanctum'])->group(function () {
            Route::post('{id}/like', [ProductController::class, 'like']);
        });

        Route::middleware(['auth:sanctum', 'shop.owner'])->group(function () {
            Route::post('/',       [ProductController::class, 'store']);
            Route::put('{id}',     [ProductController::class, 'update']);
            Route::delete('{id}',  [ProductController::class, 'destroy']);
        });
    });

    // ── Orders ────────────────────────────────────────────────────────────
    Route::middleware('auth:sanctum')->prefix('orders')->group(function () {
        Route::get('/',              [OrderController::class, 'index']);
        Route::post('/',             [OrderController::class, 'store']);
        Route::get('{id}',           [OrderController::class, 'show']);
        Route::post('{id}/cancel',   [OrderController::class, 'cancel']);

        // Seller routes
        Route::middleware('shop.owner')->group(function () {
            Route::get('shop/all',              [OrderController::class, 'shopOrders']);
            Route::put('{id}/status',           [OrderController::class, 'updateStatus']);
        });
    });

    // ── Payments ──────────────────────────────────────────────────────────
    Route::prefix('payments')->group(function () {
        Route::get('esewa/success',  [PaymentController::class, 'esewaSuccess'])->name('payment.esewa.success');
        Route::get('esewa/failure',  [PaymentController::class, 'esewaFailure'])->name('payment.esewa.failure');

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('esewa/{orderId}/initiate', [PaymentController::class, 'initiateEsewa']);
        });
    });

    // ── Health Check ──────────────────────────────────────────────────────
    Route::get('health', function () {
        return response()->json([
            'success' => true,
            'message' => 'API is healthy',
            'version' => 'v1',
            'time'    => now()->toISOString(),
        ]);
    });
});
