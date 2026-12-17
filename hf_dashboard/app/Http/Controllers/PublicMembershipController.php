<?php

namespace App\Http\Controllers;

use App\Models\MembershipApplication;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use App\Services\PaymentFinalizerService;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Public membership endpoints used by the static hforg.in website
 * (/membership/apply). No authentication — protected by throttling, the
 * fixed server-side ₹200 fee and Razorpay signature verification.
 *
 * Flow: order() stores the application + creates a Razorpay order ->
 * browser checkout -> verify() marks the transaction paid and the
 * finalizer converts the application into a premium member (and emails
 * the card). The Razorpay webhook runs the same finalizer as a safety net.
 */
class PublicMembershipController extends Controller
{
    public function __construct(
        protected RazorpayService $razorpay,
        protected PaymentFinalizerService $finalizer
    ) {
    }

    public function order(Request $request): JsonResponse
    {
        // Normalize forgiving inputs before validation.
        $request->merge([
            'phone_number' => is_string($request->input('phone_number'))
                ? preg_replace('/\s+/', '', $request->input('phone_number'))
                : $request->input('phone_number'),
            'pin' => is_string($request->input('pin'))
                ? preg_replace('/\s+/', '', $request->input('pin'))
                : $request->input('pin'),
            'aadhar_number' => is_string($request->input('aadhar_number'))
                ? preg_replace('/[\s-]+/', '', $request->input('aadhar_number'))
                : $request->input('aadhar_number'),
            'pan_number' => is_string($request->input('pan_number'))
                ? strtoupper(preg_replace('/\s+/', '', $request->input('pan_number')))
                : $request->input('pan_number'),
        ]);

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'relative_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'phone_number' => 'required|string|size:10|regex:/^[0-9]{10}$/',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:1000',
            'pin' => 'required|string|size:6|regex:/^[0-9]{6}$/',
            'aadhar_number' => 'required|string|size:12|regex:/^[0-9]{12}$/',
            'pan_number' => 'nullable|string|regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            'blood_group' => 'nullable|string|max:5',
            'district' => 'required|string|max:255',
            'block' => 'required|string|max:255',
            'gp' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'past_diseases' => 'nullable|string|max:2000',
            'health_issues' => 'nullable|string|max:2000',
            'insurance_loan_req' => 'nullable|string|max:255',
        ]);

        if (!$this->razorpay->isConfigured()) {
            return response()->json(['message' => 'Online membership is not available right now. Please call our office to join.'], 503);
        }

        // One membership per mobile / Aadhar — block obvious duplicates.
        if (Survey::where('phone_number', $validated['phone_number'])->exists()) {
            return response()->json(['message' => 'This mobile number is already registered with Humanity Foundation. If you are already a member, please call our office for help.'], 422);
        }
        if (!empty($validated['aadhar_number'])
            && Survey::where('aadhar_number', $validated['aadhar_number'])->exists()) {
            return response()->json(['message' => 'This Aadhar number is already registered with Humanity Foundation. Please call our office for help.'], 422);
        }

        $application = MembershipApplication::create(array_merge($validated, [
            'status' => 'pending',
            'amount' => RazorpayService::MEMBERSHIP_FEE,
            'source' => 'website',
        ]));

        try {
            $order = $this->razorpay->createOrder(RazorpayService::MEMBERSHIP_FEE, 'hf_membership_public_' . $application->id, [
                'purpose' => 'membership_public',
                'application_id' => (string) $application->id,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Membership Razorpay order creation failed', ['application_id' => $application->id, 'error' => $e->getMessage()]);
            $application->update(['status' => 'failed']);
            return response()->json(['message' => 'Could not start the payment. Please try again.'], 422);
        }

        $application->update(['razorpay_order_id' => $order['order_id']]);

        RazorpayTransaction::create([
            'user_id' => null,
            'purpose' => 'membership_public',
            'subject_type' => MembershipApplication::class,
            'subject_id' => $application->id,
            'order_id' => $order['order_id'],
            'amount' => RazorpayService::MEMBERSHIP_FEE,
            'currency' => $order['currency'],
            'status' => 'created',
            'payer_name' => $validated['full_name'],
            'payer_email' => $validated['email'],
            'payer_phone' => $validated['phone_number'],
        ]);

        return response()->json([
            'key_id' => $this->razorpay->keyId(),
            'order_id' => $order['order_id'],
            'amount' => $order['amount_paise'],
            'currency' => $order['currency'],
            'application_id' => $application->id,
        ]);
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        $application = MembershipApplication::where('razorpay_order_id', $validated['razorpay_order_id'])->first();
        if (!$application) {
            return response()->json(['message' => 'Application not found for this payment.'], 404);
        }

        try {
            $transaction = $this->razorpay->assertTransactionPaid(
                $validated['razorpay_order_id'],
                $validated['razorpay_payment_id'],
                $validated['razorpay_signature'],
                RazorpayService::MEMBERSHIP_FEE,
                'membership_public'
            );
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $this->finalizer->finalizePaidTransaction($transaction);

        $application->refresh();
        $member = $application->survey;

        if (!$member) {
            return response()->json([
                'message' => 'Payment received, but your membership could not be completed automatically. Please contact our office with your Payment ID: ' . $validated['razorpay_payment_id'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Welcome! Your membership is active.',
            'membership_id' => $member->patient_id,
            'name' => $member->full_name,
            'amount' => (float) $member->final_amount,
            'payment_id' => $validated['razorpay_payment_id'],
        ]);
    }
}
