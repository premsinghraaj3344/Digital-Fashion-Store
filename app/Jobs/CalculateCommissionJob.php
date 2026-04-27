<?php

namespace App\Jobs;

use App\Models\Commission;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CalculateCommissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;

    public function __construct(private int $orderId) {}

    public function handle(): void
    {
        $order = Order::with('shop')->find($this->orderId);
        if (!$order || !$order->shop) return;

        // Idempotency check
        if (Commission::where('order_id', $this->orderId)->exists()) return;

        $commissionRate   = $order->shop->commission_rate ?? 0.10; // 10% default
        $commissionAmount = round($order->total * $commissionRate, 2);
        $sellerAmount     = round($order->total - $commissionAmount, 2);

        Commission::create([
            'order_id'          => $order->id,
            'shop_id'           => $order->shop_id,
            'order_total'       => $order->total,
            'commission_rate'   => $commissionRate,
            'commission_amount' => $commissionAmount,
            'seller_amount'     => $sellerAmount,
            'status'            => 'pending',
        ]);
    }
}
