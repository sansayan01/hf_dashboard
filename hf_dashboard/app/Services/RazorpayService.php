<?php

namespace App\Services;

use App\Models\RazorpayTransaction;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Thin Razorpay REST API wrapper (no SDK dependency).
 *
 * Credentials come from config('services.razorpay') / .env only:
 *   RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET, RAZORPAY_WEBHOOK_SECRET
 */
class RazorpayService
{
    /** Fixed Premium Health Membership joining fee (INR). */
    public const MEMBERSHIP_FEE = 200.0;

    public function isConfigured(): bool
    {
        return !empty(config('services.razorpay.key_id'))
            && !empty(config('services.razorpay.key_secret'));
    }

    public function keyId(): ?string
    {
        return config('services.razorpay.key_id');
    }

    /**
     * Create a Razorpay order. Amount is in Rupees, converted to paise here.
     *
     * @return array{order_id:string, amount_paise:int, currency:string}
     */
    public function createOrder(float $amountRupees, string $receipt, array $notes = []): array
    {
        if (!$this->isConfigured()) {
            throw new RuntimeException('Razorpay is not configured. Please set RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET in .env.');
        }

        $amountPaise = (int) round($amountRupees * 100);
        if ($amountPaise < 100) {
            throw new RuntimeException('Amount must be at least ₹1.');
        }

        $response = Http::withBasicAuth(
            (string) config('services.razorpay.key_id'),
            (string) config('services.razorpay.key_secret')
        )
            ->acceptJson()
            ->timeout(25)
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountPaise,
                'currency' => 'INR',
                'receipt' => $receipt,
                'notes' => $notes,
                'payment_capture' => 1,
            ]);

        if ($response->failed()) {
            $message = $response->json('error.description')
                ?? $response->json('error.code')
                ?? 'Razorpay order creation failed.';
            throw new RuntimeException('Razorpay: ' . $message);
        }

        $data = $response->json();

        return [
            'order_id' => $data['id'],
            'amount_paise' => (int) $data['amount'],
            'currency' => $data['currency'] ?? 'INR',
        ];
    }

    /**
     * Verify the checkout handler signature: HMAC_SHA256(order_id|payment_id, key_secret).
     */
    public function verifyPaymentSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $secret = (string) config('services.razorpay.key_secret');
        if ($secret === '' || $orderId === '' || $paymentId === '' || $signature === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Verify a webhook signature against the raw request body.
     */
    public function verifyWebhookSignature(string $rawBody, ?string $signatureHeader): bool
    {
        $secret = (string) config('services.razorpay.webhook_secret');
        if ($secret === '' || empty($signatureHeader)) {
            return false;
        }

        $expected = hash_hmac('sha256', $rawBody, $secret);

        return hash_equals($expected, $signatureHeader);
    }

    /**
     * Best-effort fetch of payment details from Razorpay. Returns null on any failure.
     */
    public function fetchPayment(string $paymentId): ?array
    {
        if (!$this->isConfigured() || $paymentId === '') {
            return null;
        }

        try {
            $response = Http::withBasicAuth(
                (string) config('services.razorpay.key_id'),
                (string) config('services.razorpay.key_secret')
            )
                ->acceptJson()
                ->timeout(20)
                ->get('https://api.razorpay.com/v1/payments/' . $paymentId);

            if ($response->failed()) {
                return null;
            }

            return $response->json();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Verify a completed checkout payment end-to-end and mark its transaction paid.
     *
     * Checks (in order): transaction row exists -> HMAC signature -> optional
     * purpose/amount match -> best-effort Razorpay payment fetch (captured + amount).
     *
     * @throws RuntimeException with a user-facing message on any failure.
     */
    public function assertTransactionPaid(
        string $orderId,
        string $paymentId,
        string $signature,
        ?float $expectedAmount = null,
        ?string $expectedPurpose = null
    ): RazorpayTransaction {
        $transaction = RazorpayTransaction::where('order_id', $orderId)->first();

        if (!$transaction) {
            throw new RuntimeException('Payment order not found. Please pay again or contact the office.');
        }

        if (!$this->verifyPaymentSignature($orderId, $paymentId, $signature)) {
            throw new RuntimeException('Payment verification failed. If money was deducted, please contact the office with your payment ID.');
        }

        if ($expectedPurpose !== null && $transaction->purpose !== $expectedPurpose) {
            throw new RuntimeException('This payment is for a different purpose. Please pay again.');
        }

        if ($expectedAmount !== null && abs((float) $transaction->amount - $expectedAmount) > 0.001) {
            throw new RuntimeException('Paid amount does not match the payable amount. Please contact the office.');
        }

        if ($transaction->payment_id && $transaction->payment_id !== $paymentId) {
            throw new RuntimeException('This order is linked to a different payment. Please contact the office.');
        }

        if ($transaction->status === 'failed') {
            throw new RuntimeException('This payment failed. Please try again.');
        }

        // Best-effort enrichment/confirmation from Razorpay (signature already proves the payment).
        $payment = $this->fetchPayment($paymentId);
        $method = null;
        if ($payment) {
            $method = $payment['method'] ?? null;
            if (($payment['status'] ?? null) === 'captured'
                && isset($payment['amount'])
                && (int) $payment['amount'] !== (int) round(((float) $transaction->amount) * 100)) {
                throw new RuntimeException('Paid amount does not match the payable amount. Please contact the office.');
            }
        }

        $transaction->update([
            'status' => 'paid',
            'payment_id' => $paymentId,
            'payment_method' => $method ?: $transaction->payment_method,
            // Capture payer email/phone from Razorpay when the form didn't provide them
            // (used for sending the donation challan by email).
            'payer_email' => $transaction->payer_email ?: ($payment['email'] ?? null),
            'payer_phone' => $transaction->payer_phone ?: ($payment['contact'] ?? null),
            'paid_at' => $transaction->paid_at ?: now(),
        ]);

        return $transaction->fresh();
    }
}
