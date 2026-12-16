<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Donation;
use App\Models\MedicineDistribution;
use App\Models\RazorpayTransaction;
use App\Models\Survey;

/**
 * Applies the business effect of a paid Razorpay transaction when the record
 * already exists (membership upgrade, medicine due clearance, public donation).
 *
 * Called from the Razorpay webhook as a safety net for cases where the browser
 * was closed after payment but before the form was submitted. Every branch is
 * idempotent: if the normal form submit already applied the effect, this is a
 * no-op (and vice versa).
 *
 * Purposes whose records are created BY the payment form itself
 * (joining, medicine, pathology) are no-ops here — the form submit links the
 * transaction, and the webhook simply guarantees the transaction row is paid.
 */
class PaymentFinalizerService
{
    public function finalizePaidTransaction(RazorpayTransaction $transaction): void
    {
        if ($transaction->status !== 'paid') {
            return;
        }

        match ($transaction->purpose) {
            'membership' => $this->finalizeMembership($transaction),
            'medicine_due' => $this->finalizeMedicineDue($transaction),
            'donation' => $this->finalizeDonation($transaction),
            default => null,
        };
    }

    private function finalizeMembership(RazorpayTransaction $transaction): void
    {
        $patient = Survey::find($transaction->subject_id);
        if (!$patient || $patient->is_member) {
            return;
        }

        $amount = (float) $transaction->amount;

        $patient->membership_fee = $amount;
        $patient->discount_percentage = 0;
        $patient->discount_amount = 0;
        $patient->final_amount = $amount;
        $patient->amount_paid = $amount;
        $patient->due_amount = 0;
        $patient->payment_method = 'Razorpay (Ref: ' . $transaction->payment_id . ')';
        $patient->razorpay_order_id = $transaction->order_id;
        $patient->razorpay_payment_id = $transaction->payment_id;
        $patient->is_member = true;
        $patient->patient_id = Survey::generateMembershipId();
        $patient->save();

        app(IncentiveService::class)->applyIncentive($patient->creator, 'membership', $amount);

        ActivityLog::logActivity(
            action: 'member_registered',
            description: "Patient upgraded to Member via Razorpay: {$patient->full_name} ({$patient->patient_id})",
            modelType: 'App\Models\Survey',
            modelId: $patient->id
        );
    }

    private function finalizeMedicineDue(RazorpayTransaction $transaction): void
    {
        $distribution = MedicineDistribution::find($transaction->subject_id);
        if (!$distribution || (float) $distribution->due_amount <= 0) {
            return;
        }

        // Already credited by the clear-due form submit.
        if ($distribution->razorpay_payment_id && $distribution->razorpay_payment_id === $transaction->payment_id) {
            return;
        }

        $amount = min((float) $transaction->amount, (float) $distribution->due_amount);

        $distribution->amount_paid = (float) $distribution->amount_paid + $amount;
        $distribution->due_amount = max(0, (float) $distribution->due_amount - $amount);
        $distribution->razorpay_order_id = $transaction->order_id;
        $distribution->razorpay_payment_id = $transaction->payment_id;
        $distribution->save();
    }

    private function finalizeDonation(RazorpayTransaction $transaction): void
    {
        $donation = Donation::find($transaction->subject_id);
        if (!$donation || $donation->isPaid()) {
            return;
        }

        $donation->update([
            'status' => 'paid',
            'razorpay_order_id' => $transaction->order_id,
            'razorpay_payment_id' => $transaction->payment_id,
            'payment_method' => $transaction->payment_method,
            'paid_at' => $transaction->paid_at ?: now(),
        ]);
    }
}
