<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * A public (website) membership application from hforg.in/membership/apply.
 *
 * On Razorpay payment success, PaymentFinalizerService turns a paid
 * application into a premium member Survey owned by the website system user
 * (see websiteUser() below) and emails the member their card.
 */
class MembershipApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'relative_name',
        'age',
        'gender',
        'phone_number',
        'email',
        'address',
        'pin',
        'aadhar_number',
        'pan_number',
        'blood_group',
        'district',
        'block',
        'gp',
        'landmark',
        'past_diseases',
        'health_issues',
        'insurance_loan_req',
        'status',
        'amount',
        'razorpay_order_id',
        'razorpay_payment_id',
        'payment_method',
        'paid_at',
        'survey_id',
        'source',
    ];

    protected $casts = [
        'age' => 'integer',
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    /**
     * The inactive system user that owns every public website member.
     *
     * Created once (idempotent): designation "ro" (lowest field role, valid
     * in the users enum), status "inactive" so nobody can log in with it,
     * random unusable password, parented under the first super admin so
     * website members show up in the super admin's membership list.
     */
    public static function websiteUser(): User
    {
        $email = User::WEBSITE_MEMBERSHIP_EMAIL;

        $user = User::withTrashed()->where('email', $email)->first();

        if ($user && $user->trashed()) {
            $user->restore();
        }

        if (!$user) {
            $superAdmin = User::where('designation', 'super_admin')->orderBy('id')->first();

            // HFPM prefix (member series), number 000000 reserved so no real
            // member (HFPM000001+) can ever clash with the system account.
            $employeeId = 'HFPM000000';
            $seq = 0;
            while (User::withTrashed()->where('employee_id', $employeeId)->exists()) {
                $seq++;
                $employeeId = 'HFPM' . str_pad((string) $seq, 6, '0', STR_PAD_LEFT);
            }

            $user = User::create([
                'employee_id' => $employeeId,
                'email' => $email,
                'password' => Str::random(64),
                'designation' => 'ro',
                'status' => 'inactive',
                'parent_id' => $superAdmin?->id,
                'upline_id' => $superAdmin?->id,
                'upline_designation' => $superAdmin ? 'super_admin' : null,
                'is_office_in_charge' => false,
                'can_create_users' => false,
                'can_edit_user_details' => false,
            ]);
        }

        if (!$user->profile) {
            UserProfile::create([
                'user_id' => $user->id,
                'full_name' => 'Website Membership',
                'phone_number' => '0000000000',
            ]);
        }

        return $user;
    }
}
