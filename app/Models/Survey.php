<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $patient_id
 * @property string $full_name
 * @property string|null $relative_name
 * @property int $age
 * @property string $gender
 * @property string $phone_number
 * @property string $address
 * @property string $pin
 * @property string|null $aadhar_number
 * @property string|null $pan_number
 * @property string|null $blood_group
 * @property string|null $district
 * @property string|null $block
 * @property string|null $gp
 * @property string|null $landmark
 * @property string|null $past_diseases
 * @property string|null $health_issues
 * @property string $insurance_loan_req
 * @property bool $is_member
 * @property float|null $membership_fee
 * @property string|null $payment_method
 * @property string|null $payment_screenshot
 * @property int $created_by
 * @property-read \App\Models\User $creator
 */
class Survey extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'survey_id',
        'patient_id',
        'full_name',
        'relative_name',
        'age',
        'gender',
        'phone_number',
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
        'is_member',
        'membership_fee',
        'discount_percentage',
        'discount_amount',
        'final_amount',
        'amount_paid',
        'due_amount',
        'payment_method',
        'payment_screenshot',
        'razorpay_order_id',
        'razorpay_payment_id',
        'created_by',
        'recorded_by'
    ];

    /**
     * Auto-generate Patient ID on creation
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->survey_id) {
                $model->survey_id = static::generateSurveyId();
            }
            if ($model->is_member && !$model->patient_id) {
                $model->patient_id = static::generateMembershipId();
            }
        });

        static::deleted(function ($survey) {
            // ONLY run this for soft deletes, not for permanent force deletes
            if (!$survey->isForceDeleting()) {
                if ($survey->patient_id && strpos($survey->patient_id, 'TRASH_') !== 0) {
                    $survey->patient_id = 'TRASH_' . $survey->patient_id . '_' . $survey->id;
                }
                if ($survey->survey_id && strpos($survey->survey_id, 'TRASH_') !== 0) {
                    $survey->survey_id = 'TRASH_' . $survey->survey_id . '_' . $survey->id;
                }
                $survey->saveQuietly();
            }
        });

        static::restoring(function ($survey) {
            // When restored, assign the first available gap-filled ID
            if ($survey->is_member) {
                $survey->patient_id = self::generateMembershipId(false);
            } else {
                $survey->patient_id = self::generatePatientId(false);
            }
        });
    }

    public static function generateSurveyId($latestOnly = false)
    {
        return self::generateSequenceId('survey_id', 'HFS', 7, $latestOnly);
    }

    public static function generatePatientId($latestOnly = false)
    {
        return self::generateSequenceId('patient_id', 'HFP', 7, $latestOnly);
    }

    public static function generateMembershipId($latestOnly = false)
    {
        return self::generateSequenceId('patient_id', 'HFPM', 6, $latestOnly);
    }

    private static function generateSequenceId($column, $prefix, $length, $latestOnly)
    {
        if ($latestOnly) {
            $last = self::withTrashed()
                ->where($column, 'like', $prefix . '%')
                ->where($column, 'not like', 'TRASH_%')
                ->orderByRaw("LENGTH($column) desc")
                ->orderBy($column, 'desc')
                ->first();

            if ($last) {
                $lastSequence = (int) substr($last->$column, strlen($prefix));
                $newSequence = str_pad($lastSequence + 1, $length, '0', STR_PAD_LEFT);
            } else {
                $newSequence = str_pad(1, $length, '0', STR_PAD_LEFT);
            }
        } else {
            // Find first gap among active users
            $existingIds = self::withTrashed()
                ->where($column, 'like', $prefix . '%')
                ->where($column, 'not like', 'TRASH_%')
                ->pluck($column)
                ->map(function ($id) use ($prefix) {
                    $seqPart = substr($id, strlen($prefix));
                    return is_numeric($seqPart) ? (int) $seqPart : null;
                })
                ->filter()
                ->toArray();

            sort($existingIds);

            $next = 1;
            foreach ($existingIds as $id) {
                if ($id == $next) {
                    $next++;
                } elseif ($id > $next) {
                    break;
                }
            }
            $newSequence = str_pad($next, $length, '0', STR_PAD_LEFT);
        }

        // Final verification to ensure we don't return a duplicate
        $candidateId = $prefix . $newSequence;
        while (\Illuminate\Support\Facades\DB::table('surveys')->where($column, $candidateId)->exists()) {
            $seq = (int) substr($candidateId, strlen($prefix));
            $seq++;
            $newSequence = str_pad($seq, $length, '0', STR_PAD_LEFT);
            $candidateId = $prefix . $newSequence;
        }

        return $candidateId;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicineDistributions()
    {
        return $this->hasMany(MedicineDistribution::class, 'patient_id');
    }

    public function pathologyTests()
    {
        return $this->hasMany(PathologyTest::class, 'patient_id');
    }
}
