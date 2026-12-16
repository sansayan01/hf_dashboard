<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\RazorpayTransaction;
use App\Services\PaymentFinalizerService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Public donation endpoints used by the static hforg.in website (/donate).
 * No authentication — protected by throttling, amount limits and Razorpay
 * signature verification. The key SECRET never leaves the server; only the
 * (public) key id is returned to the browser checkout.
 */
class PublicDonationController extends Controller
{
    public function __construct(
        protected RazorpayService $razorpay,
        protected PaymentFinalizerService $finalizer
    ) {
    }

    public function order(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:1000000',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:15',
            'message' => 'nullable|string|max:500',
        ]);

        if (!$this->razorpay->isConfigured()) {
            return response()->json(['message' => 'Online donation is not available right now. Please contact our donation desk.'], 503);
        }

        $donation = Donation::create([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'amount' => $validated['amount'],
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        try {
            $order = $this->razorpay->createOrder((float) $validated['amount'], 'donation_' . $donation->id, [
                'purpose' => 'donation',
                'donation_id' => (string) $donation->id,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Donation Razorpay order creation failed', ['donation_id' => $donation->id, 'error' => $e->getMessage()]);
            $donation->update(['status' => 'failed']);
            return response()->json(['message' => 'Could not start the payment. Please try again.'], 422);
        }

        $donation->update(['razorpay_order_id' => $order['order_id']]);

        RazorpayTransaction::create([
            'user_id' => null,
            'purpose' => 'donation',
            'subject_type' => Donation::class,
            'subject_id' => $donation->id,
            'order_id' => $order['order_id'],
            'amount' => $validated['amount'],
            'currency' => $order['currency'],
            'status' => 'created',
            'payer_name' => $validated['name'] ?? null,
            'payer_email' => $validated['email'] ?? null,
            'payer_phone' => $validated['phone'] ?? null,
        ]);

        return response()->json([
            'key_id' => $this->razorpay->keyId(),
            'order_id' => $order['order_id'],
            'amount' => $order['amount_paise'],
            'currency' => $order['currency'],
            'donation_id' => $donation->id,
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $donation = Donation::where('razorpay_order_id', $validated['razorpay_order_id'])->first();
        if (!$donation) {
            return response()->json(['message' => 'Donation not found for this payment.'], 404);
        }

        try {
            $transaction = $this->razorpay->assertTransactionPaid(
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature'],
                (float) $donation->amount,
                'donation'
            );
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $this->finalizer->finalizePaidTransaction($transaction);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your donation has been received.',
            'payment_id' => $validated['razorpay_payment_id'],
            'amount' => (float) $donation->amount,
        ]);
    }
}
