<?php

namespace App\Core\Modules\Payment\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EsewaService
{
    private string $merchantCode;
    private string $secretKey;
    private string $baseUrl;
    private string $verifyUrl;

    public function __construct()
    {
        $this->merchantCode = config('services.esewa.merchant_code', 'EPAYTEST');
        $this->secretKey    = config('services.esewa.secret_key', '8gBm/:&EnhH.1/q');
        $this->baseUrl      = config('services.esewa.base_url', 'https://rc-epay.esewa.com.np');
        $this->verifyUrl    = config('services.esewa.verify_url', 'https://rc-epay.esewa.com.np/api/epay/transaction/status/');
    }

    /**
     * Generate eSewa payment form data
     */
    public function generatePaymentData(Order $order): array
    {
        $transactionUuid = 'TXN-' . $order->id . '-' . time();
        $amount          = $order->total;
        $taxAmount       = $order->tax;
        $totalAmount     = $order->total;

        $signature = $this->generateSignature($amount, $taxAmount, $totalAmount, $transactionUuid);

        return [
            'amount'           => $amount,
            'tax_amount'       => $taxAmount,
            'total_amount'     => $totalAmount,
            'transaction_uuid' => $transactionUuid,
            'product_code'     => $this->merchantCode,
            'product_service_charge' => 0,
            'product_delivery_charge' => 0,
            'success_url'      => route('payment.esewa.success'),
            'failure_url'      => route('payment.esewa.failure'),
            'signed_field_names' => 'total_amount,transaction_uuid,product_code',
            'signature'        => $signature,
            'payment_url'      => $this->baseUrl . '/api/epay/main/v2/form',
        ];
    }

    /**
     * Verify eSewa payment callback
     */
    public function verifyPayment(string $encodedData): array
    {
        $decoded = json_decode(base64_decode($encodedData), true);

        if (!$decoded) {
            return ['success' => false, 'message' => 'Invalid payment data'];
        }

        $transactionCode = $decoded['transaction_code'] ?? null;
        $status          = $decoded['status'] ?? null;
        $totalAmount     = $decoded['total_amount'] ?? null;
        $transactionUuid = $decoded['transaction_uuid'] ?? null;
        $productCode     = $decoded['product_code'] ?? null;

        if ($status !== 'COMPLETE') {
            return ['success' => false, 'message' => 'Payment not completed', 'data' => $decoded];
        }

        // Verify with eSewa API
        $verified = $this->verifyWithEsewa($productCode, $totalAmount, $transactionUuid);

        if (!$verified) {
            return ['success' => false, 'message' => 'Payment verification failed'];
        }

        return [
            'success'          => true,
            'transaction_code' => $transactionCode,
            'transaction_uuid' => $transactionUuid,
            'total_amount'     => $totalAmount,
            'data'             => $decoded,
        ];
    }

    /**
     * Verify transaction status with eSewa API
     */
    private function verifyWithEsewa(string $productCode, string $totalAmount, string $transactionUuid): bool
    {
        try {
            $response = Http::get($this->verifyUrl, [
                'product_code'     => $productCode,
                'total_amount'     => $totalAmount,
                'transaction_uuid' => $transactionUuid,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                return ($data['status'] ?? '') === 'COMPLETE';
            }
        } catch (\Exception $e) {
            Log::error('eSewa verification error: ' . $e->getMessage());
        }

        return false;
    }

    /**
     * Generate HMAC-SHA256 signature
     */
    private function generateSignature(float $amount, float $taxAmount, float $totalAmount, string $transactionUuid): string
    {
        $message = "total_amount={$totalAmount},transaction_uuid={$transactionUuid},product_code={$this->merchantCode}";
        $hash    = hash_hmac('sha256', $message, $this->secretKey, true);
        return base64_encode($hash);
    }

    /**
     * Record payment in database (idempotent)
     */
    public function recordPayment(Order $order, array $verificationData): Payment
    {
        return Payment::firstOrCreate(
            ['gateway_transaction_id' => $verificationData['transaction_uuid']],
            [
                'order_id'                => $order->id,
                'user_id'                 => $order->user_id,
                'gateway'                 => 'esewa',
                'gateway_transaction_id'  => $verificationData['transaction_uuid'],
                'amount'                  => $verificationData['total_amount'],
                'currency'                => 'NPR',
                'status'                  => 'completed',
                'payload'                 => $verificationData['data'],
                'verified_at'             => now(),
            ]
        );
    }
}
