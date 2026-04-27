<?php

namespace App\Core\Modules\Payment\Controllers;

use App\Core\Base\BaseController;
use App\Core\Modules\Order\Services\OrderService;
use App\Core\Modules\Payment\Services\EsewaService;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends BaseController
{
    public function __construct(
        private EsewaService $esewaService,
        private OrderService $orderService,
    ) {}

    /**
     * Initiate eSewa payment
     */
    public function initiateEsewa(int $orderId, Request $request): JsonResponse
    {
        $order = Order::where('id', $orderId)
            ->where('user_id', $request->user()->id)
            ->where('status', 'pending')
            ->firstOrFail();

        if ($order->payment?->status === 'completed') {
            return $this->error('Order already paid', 400);
        }

        $paymentData = $this->esewaService->generatePaymentData($order);

        return $this->success($paymentData, 'Payment initiated');
    }

    /**
     * eSewa success callback
     */
    public function esewaSuccess(Request $request): JsonResponse
    {
        $encodedData = $request->get('data');

        if (!$encodedData) {
            return $this->error('Invalid callback data', 400);
        }

        $verification = $this->esewaService->verifyPayment($encodedData);

        if (!$verification['success']) {
            Log::warning('eSewa payment verification failed', $verification);
            return $this->error($verification['message'], 400);
        }

        // Extract order ID from transaction UUID (TXN-{orderId}-{timestamp})
        $parts   = explode('-', $verification['transaction_uuid']);
        $orderId = $parts[1] ?? null;

        if (!$orderId) {
            return $this->error('Cannot resolve order from transaction', 400);
        }

        $order = Order::findOrFail($orderId);

        // Idempotency: skip if already processed
        if ($order->payment?->status === 'completed') {
            return $this->success(['order' => $order], 'Payment already processed');
        }

        // Record payment
        $payment = $this->esewaService->recordPayment($order, $verification);

        // Update order status
        $this->orderService->updateStatus($order->id, 'confirmed');

        // Dispatch commission calculation
        \App\Jobs\CalculateCommissionJob::dispatch($order->id);

        return $this->success([
            'order'   => $order->fresh(),
            'payment' => $payment,
        ], 'Payment successful');
    }

    /**
     * eSewa failure callback
     */
    public function esewaFailure(Request $request): JsonResponse
    {
        Log::warning('eSewa payment failed', $request->all());
        return $this->error('Payment failed or cancelled', 400);
    }
}
