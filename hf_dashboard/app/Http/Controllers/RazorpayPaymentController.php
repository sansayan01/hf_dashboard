<?php

namespace App\Http\Controllers;

use App\Models\MedicineDistribution;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use App\Models\User;
use App\Services\PaymentFinalizerService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RazorpayPaymentController extends Controller
{
    public function __construct(
        protected RazorpayService $razorpay,
        protected PaymentFinalizerService $finalizer
    ) {
    }

    /**
     * Create a Razorpay order for an authenticated dashboard payment.
     *
     * Amounts for fixed-fee purposes (membership, joining, medicine_due) are
     * resolved server-side — the client-sent amount is never trusted for them.
     * For medicine/pathology the amount comes from the (staff-filled) form and
     * is re-verified against the transaction row on final submit.
     */
    public function createOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'purpose' => 'required|in:membership,joining,medicine,pathology,medicine_due',
            'subject_id' => 'nullable|integer',
            'amount' => 'nullable|numeric|min:1|max:1000000',
            'designation' => 'nullable|string|max:50',
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:15',
        ]);

        $user = User::getEffectiveUser() ?? auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Please log in again.'], 401);
        }

        $purpose = $validated['purpose'];
        $subjectId = $validated['subject_id'] ?? null;
        $subjectType = null;
        $meta = [];

        try {
            switch ($purpose) {
                case 'membership':
                    if (!$user->hasPermission('membership.register')) {
                        abort(403, 'Unauthorized access.');
                    }
                    $patient = Survey::findOrFail($subjectId);
                    if ($user->id !== $patient->created_by && !$user->canAccess($patient->creator)) {
                        abort(403, 'Unauthorized access.');
                    }
                    if ($patient->is_member) {
                        return response()->json(['message' => 'This patient is already a premium member.'], 422);
                    }
                    $amount = RazorpayService::MEMBERSHIP_FEE;
                    $subjectType = Survey::class;
                    break;

                case 'joining':
                    if (!$user->canCreateUsers()) {
                        abort(403, 'You do not have permission to create users.');
                    }
                    $designation = $validated['designation'] ?? null;
                    $amount = $designation ? (float) User::getJoiningDonationAmount($designation) : 0;
                    if ($amount <= 0) {
                        return response()->json(['message' => 'No joining donation is required for this role.'], 422);
                    }
                    $meta['designation'] = $designation;
                    break;

                case 'medicine':
                case 'pathology':
                    if ($purpose === 'pathology' && !$user->hasPermission('pathology.add')) {
                        abort(403, 'Unauthorized access.');
                    }
                    $amount = (float) ($validated['amount'] ?? 0);
                    if ($amount <= 0) {
                        return response()->json(['message' => 'Amount to pay must be greater than ₹0.'], 422);
                    }
                    $subjectType = $subjectId ? Survey::class : null;
                    break;

                case 'medicine_due':
                    if (!$user->hasPermission('finances.clear_due')) {
                        abort(403, 'Unauthorized access.');
                    }
                    $distribution = MedicineDistribution::findOrFail($subjectId);
                    if ((float) $distribution->due_amount <= 0) {
                        return response()->json(['message' => 'No due amount to clear.'], 422);
                    }
                    $requested = (float) ($validated['amount'] ?? $distribution->due_amount);
                    if ($requested <= 0 || $requested > (float) $distribution->due_amount) {
                        return response()->json(['message' => 'Amount must be between ₹1 and the due amount.'], 422);
                    }
                    $amount = $requested;
                    $subjectType = MedicineDistribution::class;
                    break;
            }
        } catch (\Illuminate\Http\Exceptions\HttpResponseException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // abort(403) / findOrFail land here as exceptions — preserve 403s.
            if ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException) {
                throw $e;
            }
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['message' => 'Record not found.'], 404);
            }
            throw $e;
        }

        try {
            $receipt = Str::limit('hf_' . $purpose . '_' . Str::lower(Str::random(8)), 40, '');
            $order = $this->razorpay->createOrder((float) $amount, $receipt, [
                'purpose' => $purpose,
                'subject_id' => $subjectId ? (string) $subjectId : '',
                'user_id' => (string) auth()->id(),
                'designation' => $meta['designation'] ?? '',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Razorpay order creation failed', ['purpose' => $purpose, 'error' => $e->getMessage()]);
            return response()->json(['message' => $e->getMessage()], 422);
        }

        RazorpayTransaction::create([
            'user_id' => auth()->id(),
            'purpose' => $purpose,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'order_id' => $order['order_id'],
            'amount' => $amount,
            'currency' => $order['currency'],
            'status' => 'created',
            'payer_name' => $validated['name'] ?? null,
            'payer_email' => $validated['email'] ?? null,
            'payer_phone' => $validated['phone'] ?? null,
            'meta' => $meta ?: null,
        ]);

        return response()->json([
            'key_id' => $this->razorpay->keyId(),
            'order_id' => $order['order_id'],
            'amount' => $order['amount_paise'],
            'currency' => $order['currency'],
        ]);
    }

    /**
     * Razorpay webhook endpoint (public, CSRF-exempt, signature-verified).
     * Events handled: payment.captured, order.paid, payment.failed.
     */
    public function webhook(Request $request): JsonResponse
    {
        $rawBody = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');

        if (!$this->razorpay->verifyWebhookSignature($rawBody, $signature)) {
            Log::warning('Razorpay webhook signature verification failed');
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $payload = json_decode($rawBody, true) ?: [];
        $event = $payload['event'] ?? '';
        $payment = $payload['payload']['payment']['entity'] ?? [];

        $orderId = $payment['order_id'] ?? null;
        if (!$orderId) {
            return response()->json(['status' => 'ignored']);
        }

        $transaction = RazorpayTransaction::where('order_id', $orderId)->first();
        if (!$transaction) {
            return response()->json(['status' => 'ignored']);
        }

        if (in_array($event, ['payment.captured', 'order.paid'], true)) {
            if ($transaction->status !== 'paid') {
                $transaction->update([
                    'status' => 'paid',
                    'payment_id' => $payment['id'] ?? $transaction->payment_id,
                    'payment_method' => $payment['method'] ?? $transaction->payment_method,
                    'payer_email' => $payment['email'] ?? $transaction->payer_email,
                    'payer_phone' => $payment['contact'] ?? $transaction->payer_phone,
                    'paid_at' => now(),
                ]);
                $transaction = $transaction->fresh();
            }

            $this->finalizer->finalizePaidTransaction($transaction);
        } elseif ($event === 'payment.failed') {
            if ($transaction->status !== 'paid') {
                $transaction->update([
                    'status' => 'failed',
                    'payment_id' => $payment['id'] ?? $transaction->payment_id,
                ]);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
