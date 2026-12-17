<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Survey;
use App\Models\User;
use App\Services\IncentiveService;

class MembershipController extends Controller
{
    /**
     * Display a listing of premium (membership) patients.
     */
    public function index(Request $request)
    {
        $user = User::getEffectiveUser();

        if (!$user->hasPermission('membership.view')) {
            abort(403, 'Unauthorized access.');
        }

        // Get all members this user is allowed to see
        if ($user->designation === 'staff') {
            $allowedIds = Survey::pluck('created_by')->unique()->toArray();
        } else {
            $downline = $user->getAllDownline();
            $allowedIds = collect([$user])->merge($downline)->pluck('id')->toArray();

            // Website members (hforg.in/membership/apply) ultimately took a
            // membership too, so they belong in Membership Management for
            // everyone with membership.view — not just the super admin.
            $websiteOwnerId = $this->websiteMemberOwnerId();
            if ($websiteOwnerId) {
                $allowedIds[] = $websiteOwnerId;
            }
        }

        $query = Survey::with([
            'creator.profile' => function ($q) {
                // Ensure profile is loaded for stats if needed
            }
        ])
            ->where('is_member', true)
            ->whereIn('created_by', $allowedIds);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('patient_id', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        $patients = $query->latest()->paginate(20)->withQueryString();

        if ($request->ajax()) {
            $stats = [
                'total' => $patients->total(),
                'monthly_growth' => (clone $query)->where('created_at', '>=', now()->subMonth())->count(),
                'active_plans' => (clone $query)->whereHas('appointments')->count(),
            ];

            return response()->json([
                'table_html' => view('membership.partials.table', compact('patients'))->render(),
                'pagination_html' => $patients->hasPages() ? (string) $patients->links() : '',
                'total' => $patients->total(),
                'stats' => $stats,
            ]);
        }

        return view('membership.index', compact('patients'));
    }

    /**
     * Show the membership registration form or details for a specific patient.
     */
    public function show(Survey $patient)
    {
        // Permission & Authorization Check
        $user = User::getEffectiveUser();
        if (!$user->hasPermission('membership.view')) {
            abort(403, 'Unauthorized access.');
        }
        if ($user->id !== $patient->created_by && !$user->canAccess($patient->creator) && !$this->isWebsiteMember($patient)) {
            abort(403);
        }

        if ($patient->is_member) {
            return view('membership.show', compact('patient'));
        }

        return view('membership.registration', compact('patient'));
    }

    /**
     * Register a patient as a member.
     */
    public function register(Request $request, Survey $patient)
    {
        // Permission & Authorization Check
        $user = User::getEffectiveUser();
        if (!$user->hasPermission('membership.register')) {
            abort(403, 'Unauthorized access.');
        }
        if ($user->id !== $patient->created_by && !$user->canAccess($patient->creator) && !$this->isWebsiteMember($patient)) {
            abort(403);
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'relative_name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:120',
            'gender' => 'required|in:male,female,other',
            'phone_number' => 'required|string|size:10|unique:surveys,phone_number,' . $patient->id,
            'address' => 'required|string',
            'pin' => 'required|string|size:6',
            'aadhar_number' => 'required|string|size:12|unique:surveys,aadhar_number,' . $patient->id,
            'pan_number' => 'nullable|string|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
            'blood_group' => 'nullable|string|max:5',
            'district' => 'required|string|max:255',
            'block' => 'required|string|max:255',
            'gp' => 'required|string|max:255',
            'landmark' => 'nullable|string|max:255',
            'past_diseases' => 'nullable|string',
            'health_issue_category' => 'nullable|array',
            'health_issue_other' => 'nullable|string',
            'insurance_loan_req' => 'nullable|string',
            'membership_fee' => 'required|numeric',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'final_amount' => 'nullable|numeric|min:0',
            'amount_paid' => 'nullable|numeric|min:0',
            'due_amount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|string|max:255',
            'razorpay_order_id' => 'required_without:coupon_code|nullable|string',
            'razorpay_payment_id' => 'required_without:coupon_code|nullable|string',
            'razorpay_signature' => 'required_without:coupon_code|nullable|string',
            'coupon_code' => 'nullable|string|exists:coupon_codes,code',
        ]);

        // Fill the model with validated data first
        $patient->fill($validated);

        $couponUsed = false;
        $coupon = null;

        if ($request->filled('coupon_code')) {
            $code = strtoupper(trim($request->coupon_code));
            $coupon = \App\Models\CouponCode::where('code', $code)->first();

            if ($coupon && $coupon->isValid('membership')) {
                $couponUsed = true;
                $patient->payment_method = 'Coupon: ' . $coupon->code;
                $patient->membership_fee = 0;
                $patient->discount_percentage = 0;
                $patient->discount_amount = 0;
                $patient->final_amount = 0;
                $patient->amount_paid = 0;
                $patient->due_amount = 0;
            } else {
                $errorMessage = $coupon ? $coupon->getValidationError('membership') : 'Invalid coupon code. Please check and try again.';
                return back()->withInput()->with('error', $errorMessage);
            }
        }

        // Razorpay verification (if not coupon). Amount is fixed server-side —
        // client-sent fee/amount fields are overridden after verification.
        $wasMember = $patient->is_member;
        if (!$couponUsed) {
            try {
                $transaction = app(\App\Services\RazorpayService::class)->assertTransactionPaid(
                    (string) $request->razorpay_order_id,
                    (string) $request->razorpay_payment_id,
                    (string) $request->razorpay_signature,
                    \App\Services\RazorpayService::MEMBERSHIP_FEE,
                    'membership'
                );
            } catch (\Throwable $e) {
                return back()->withInput()->with('error', $e->getMessage());
            }

            $fee = \App\Services\RazorpayService::MEMBERSHIP_FEE;
            $patient->payment_method = 'Razorpay (Ref: ' . $transaction->payment_id . ')';
            $patient->membership_fee = $fee;
            $patient->discount_percentage = 0;
            $patient->discount_amount = 0;
            $patient->final_amount = $fee;
            $patient->amount_paid = $fee;
            $patient->due_amount = 0;
            $patient->razorpay_order_id = $transaction->order_id;
            $patient->razorpay_payment_id = $transaction->payment_id;
        }

        // Upgrade to member
        if ($couponUsed) {
            $coupon->markAsUsed(auth()->id());
        }
        $patient->is_member = true;

        // Generate and assign new Membership ID (unless the Razorpay webhook
        // already upgraded this patient — then keep its ID and don't re-incentivize)
        if (!$wasMember) {
            $patient->patient_id = Survey::generateMembershipId();
        }

        $patient->save();

        if (!$wasMember) {
            // Automate Incentive and Attendance
            // Like medicine and pathology, the incentive goes to the RO (patient creator)
            app(IncentiveService::class)->applyIncentive($patient->creator, 'membership', $patient->final_amount);
        }

        \App\Models\ActivityLog::logActivity(
            action: 'member_registered',
            description: "Patient upgraded to Member: {$patient->full_name} ({$patient->patient_id})",
            modelType: 'App\Models\Survey',
            modelId: $patient->id
        );

        return redirect()->route('membership.index')->with('success', 'Member registered successfully! Record moved to Membership section.');
    }

    /**
     * Cancel a patient's membership (Admin only).
     */
    public function cancel(Request $request, Survey $patient)
    {
        // Permission & Authorization Check
        $user = User::getEffectiveUser();
        if (!$user->hasPermission('membership.cancel')) {
            abort(403, 'Unauthorized: You do not have permission to cancel memberships.');
        }

        $patient->is_member = false;
        // Re-generate a Patient ID with the 'HFP' prefix
        $patient->patient_id = Survey::generatePatientId();
        $patient->save();

        // Create a placeholder appointment so they appear in the "Patient" section immediately
        \App\Models\Appointment::create([
            'survey_id' => $patient->id,
            'doctor_type' => 'Membership Cancellation Transfer',
            'location' => 'Registry Transfer',
            'appointment_date' => now()->toDateString(),
            'appointment_time' => now()->toTimeString(),
            'created_by' => auth()->id(),
            'status' => 'successful'
        ]);

        \App\Models\ActivityLog::logActivity(
            action: 'member_cancelled',
            description: "Membership cancelled for: {$patient->full_name} ({$patient->patient_id})",
            modelType: 'App\Models\Survey',
            modelId: $patient->id
        );

        return redirect()->route('patients.index')->with('success', 'Membership cancelled successfully! Record moved to Patients section.');
    }

    /** ID of the website system user that owns hforg.in members, if it exists. */
    private function websiteMemberOwnerId(): ?int
    {
        $id = User::where('email', User::WEBSITE_MEMBERSHIP_EMAIL)->value('id');

        return $id ? (int) $id : null;
    }

    /** True when the member joined via the public website (hforg.in). */
    private function isWebsiteMember(Survey $patient): bool
    {
        $ownerId = $this->websiteMemberOwnerId();

        return $ownerId !== null && (int) $patient->created_by === $ownerId;
    }
}
