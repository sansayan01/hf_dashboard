<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\MedicineDistribution;
use App\Models\MembershipApplication;
use App\Models\PathologyTest;
use App\Models\RazorpayTransaction;
use App\Models\Survey;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

/**
 * Unified payment ledger across all payment points of the portal:
 * - donations (hforg.in + offline)
 * - health memberships (office + website)
 * - joining donations (team / volunteer roles)
 * - medicine dispensations
 * - pathology tests
 *
 * Produces normalized rows + summary stats for the Payments & Donations hub.
 */
class PaymentLedgerService
{
    public const STREAMS = [
        'all' => 'All Payments',
        'donation' => 'Donations',
        'membership' => 'Membership',
        'joining' => 'Joining Donation',
        'medicine' => 'Medicines',
        'pathology' => 'Pathology',
        'razorpay' => 'Razorpay Orders',
    ];

    public const STATUSES = [
        'paid' => 'Paid',
        'partial' => 'Partial',
        'pending' => 'Pending',
        'failed' => 'Failed',
    ];

    /**
     * Build normalized ledger rows for the given filters.
     *
     * @param array{stream?:string,status?:string,search?:string,date_from?:string,date_to?:string,sort?:string} $filters
     */
    public function rows(array $filters = []): Collection
    {
        $stream = $filters['stream'] ?? 'all';

        if ($stream === 'razorpay') {
            $rows = $this->razorpayRows();
        } else {
            $rows = collect();
            if ($stream === 'all' || $stream === 'donation') {
                $rows = $rows->concat($this->donationRows());
            }
            if ($stream === 'all' || $stream === 'membership') {
                $rows = $rows->concat($this->membershipRows());
            }
            if ($stream === 'all' || $stream === 'joining') {
                $rows = $rows->concat($this->joiningRows());
            }
            if ($stream === 'all' || $stream === 'medicine') {
                $rows = $rows->concat($this->medicineRows());
            }
            if ($stream === 'all' || $stream === 'pathology') {
                $rows = $rows->concat($this->pathologyRows());
            }
        }

        $rows = $rows->filter(function (array $row) use ($filters) {
            if (!empty($filters['stream']) && $filters['stream'] !== 'all' && $row['stream'] !== $filters['stream']) {
                return false;
            }
            if (!empty($filters['status']) && $row['status'] !== $filters['status']) {
                return false;
            }
            if (!empty($filters['date_from']) && $row['date'] && $row['date']->lt(Carbon::parse($filters['date_from'])->startOfDay())) {
                return false;
            }
            if (!empty($filters['date_to']) && $row['date'] && $row['date']->gt(Carbon::parse($filters['date_to'])->endOfDay())) {
                return false;
            }
            if (!empty($filters['search'])) {
                $needle = mb_strtolower(trim($filters['search']));
                $haystack = mb_strtolower(implode(' ', array_filter([
                    $row['title'] ?? '',
                    $row['subtitle'] ?? '',
                    $row['description'] ?? '',
                    $row['reference'] ?? '',
                    $row['payment_id'] ?? '',
                    $row['stream_label'] ?? '',
                    $row['method'] ?? '',
                ])));
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }
            return true;
        });

        $sort = $filters['sort'] ?? 'date_desc';
        $rows = $rows->sort(function (array $a, array $b) use ($sort) {
            return match ($sort) {
                'date_asc' => ($a['date']?->timestamp ?? 0) <=> ($b['date']?->timestamp ?? 0),
                'amount_desc' => $b['total'] <=> $a['total'],
                'paid_desc' => $b['paid'] <=> $a['paid'],
                'due_desc' => $b['due'] <=> $a['due'],
                default => ($b['date']?->timestamp ?? 0) <=> ($a['date']?->timestamp ?? 0),
            };
        })->values();

        return $rows;
    }

    /**
     * @param Collection<int,array<string,mixed>> $rows
     * @return array<string,mixed>
     */
    public function stats(Collection $rows): array
    {
        $collected = (float) $rows->sum('paid');
        $due = (float) $rows->sum('due');
        $billed = (float) $rows->sum('total');

        $byStream = [];
        foreach (self::STREAMS as $key => $label) {
            if ($key === 'all') {
                continue;
            }
            $subset = $rows->where('stream', $key);
            $byStream[$key] = [
                'label' => $label,
                'count' => $subset->count(),
                'collected' => (float) $subset->sum('paid'),
                'due' => (float) $subset->sum('due'),
            ];
        }

        $thisMonth = (float) $rows->filter(fn ($r) => $r['date'] && $r['date']->isCurrentMonth())->sum('paid');
        $unpaidCount = $rows->whereIn('status', ['pending', 'partial', 'failed'])->count();

        return [
            'collected' => $collected,
            'due' => $due,
            'billed' => $billed,
            'count' => $rows->count(),
            'thisMonth' => $thisMonth,
            'unpaidCount' => $unpaidCount,
            'paidCount' => $rows->where('status', 'paid')->count(),
            'partialCount' => $rows->where('status', 'partial')->count(),
            'pendingCount' => $rows->where('status', 'pending')->count(),
            'failedCount' => $rows->where('status', 'failed')->count(),
            'byStream' => $byStream,
        ];
    }

    /**
     * Stream and status counts (without applying stream/status filters).
     *
     * @param array<string,mixed> $filters
     * @return array{streams:array<string,int>,statuses:array<string,int>}
     */
    public function counts(array $filters): array
    {
        $base = $filters;
        unset($base['stream'], $base['status']);

        $rows = $this->rows(array_merge($base, ['stream' => 'all']));

        $streams = ['all' => $rows->count()];
        foreach (self::STREAMS as $key => $label) {
            if ($key === 'all') {
                continue;
            }
            $streams[$key] = $rows->where('stream', $key)->count();
        }
        $streams['razorpay'] = count($this->razorpayRows());

        $statuses = ['all' => $rows->count()];
        foreach (self::STATUSES as $key => $label) {
            $statuses[$key] = $rows->where('status', $key)->count();
        }

        return ['streams' => $streams, 'statuses' => $statuses];
    }

    private function donationRows(): Collection
    {
        if (!Schema::hasTable('donations')) {
            return collect();
        }

        $canEdit = Auth::user()?->hasFinancePermission('edit');
        $canView = Auth::user()?->hasFinancePermission('view');

        return Donation::query()->latest('created_at')->get()->map(function (Donation $d) use ($canEdit, $canView) {
            $isPaid = $d->status === 'paid';
            $status = $isPaid ? 'paid' : ($d->status === 'failed' ? 'failed' : 'pending');
            $amount = (float) $d->amount;

            $link = null;
            if ($canEdit) {
                $link = route('donations.edit', $d);
            } elseif ($canView && $isPaid) {
                $link = route('donations.receipt', $d);
            }

            return [
                'key' => 'donation-' . $d->id,
                'stream' => 'donation',
                'stream_label' => 'Donation',
                'id' => $d->id,
                'date' => $d->paid_at ?? $d->created_at,
                'title' => $d->donorName(),
                'subtitle' => trim(implode(' · ', array_filter([$d->email, $d->phone]))),
                'description' => $d->message ?: 'General Donation',
                'reference' => $d->receipt_number ?: ('DON-' . str_pad((string) $d->id, 4, '0', STR_PAD_LEFT)),
                'total' => $amount,
                'paid' => $isPaid ? $amount : 0.0,
                'due' => $isPaid ? 0.0 : $amount,
                'status' => $status,
                'method' => $this->methodLabel($d->payment_method, $d->razorpay_payment_id),
                'gateway' => $d->razorpay_payment_id ? 'Razorpay' : ucfirst($d->source ?? 'offline'),
                'payment_id' => $d->razorpay_payment_id,
                'link' => $link,
                'link_label' => $isPaid && !$canEdit ? 'Receipt' : 'Open',
            ];
        });
    }

    private function membershipRows(): Collection
    {
        $rows = collect();

        $surveys = Survey::query()->where('is_member', true)->latest('created_at')->get();
        $canViewPatient = Auth::user()?->hasPermission('patients.view');

        foreach ($surveys as $s) {
            $total = (float) ($s->final_amount ?: $s->membership_fee ?: 200);
            $paid = (float) ($s->amount_paid ?? 0);
            $due = (float) ($s->due_amount ?? 0);

            // Historical members may not have amount_paid filled; treat active membership as paid.
            if ($paid <= 0 && $due <= 0) {
                $paid = $total;
            }

            $rows->push([
                'key' => 'membership-' . $s->id,
                'stream' => 'membership',
                'stream_label' => 'Membership',
                'id' => $s->id,
                'date' => $s->updated_at ?? $s->created_at,
                'title' => $s->full_name,
                'subtitle' => trim(implode(' · ', array_filter([$s->patient_id, $s->phone_number]))),
                'description' => 'Health Membership (1 year)',
                'reference' => $s->patient_id ?: ('MEM-' . $s->id),
                'total' => $total,
                'paid' => min($paid, max($total, $paid)),
                'due' => $due,
                'status' => $this->resolveStatus($total, $paid, $due),
                'method' => $this->methodLabel($s->payment_method, $s->razorpay_payment_id),
                'gateway' => $s->razorpay_payment_id ? 'Razorpay' : 'Manual / Office',
                'payment_id' => $s->razorpay_payment_id,
                'link' => $canViewPatient ? route('patients.show', $s->id) : null,
                'link_label' => 'Patient',
            ]);
        }

        // Website membership attempts that were not completed (pending / failed).
        if (Schema::hasTable('membership_applications')) {
            $apps = MembershipApplication::query()
                ->whereIn('status', ['pending', 'failed'])
                ->latest('created_at')
                ->get();

            foreach ($apps as $a) {
                $amount = (float) ($a->amount ?: 200);
                $rows->push([
                    'key' => 'membership-app-' . $a->id,
                    'stream' => 'membership',
                    'stream_label' => 'Membership',
                    'id' => $a->id,
                    'date' => $a->created_at,
                    'title' => $a->full_name,
                    'subtitle' => trim(implode(' · ', array_filter([$a->phone_number, $a->email]))),
                    'description' => 'Website membership application (not completed)',
                    'reference' => 'WEB-MEM-' . str_pad((string) $a->id, 4, '0', STR_PAD_LEFT),
                    'total' => $amount,
                    'paid' => 0.0,
                    'due' => $amount,
                    'status' => $a->status === 'failed' ? 'failed' : 'pending',
                    'method' => $this->methodLabel($a->payment_method, $a->razorpay_payment_id),
                    'gateway' => $a->razorpay_payment_id ? 'Razorpay' : 'Website',
                    'payment_id' => $a->razorpay_payment_id,
                    'link' => null,
                    'link_label' => null,
                ]);
            }
        }

        return $rows;
    }

    private function joiningRows(): Collection
    {
        $canViewUser = Auth::user()?->hasPermission('team.view');

        return User::with('profile')
            ->where('joining_donation', '>', 0)
            ->where('email', '!=', 'website-membership@hforg.in')
            ->latest('created_at')
            ->get()
            ->map(function (User $u) use ($canViewUser) {
                $total = (float) $u->joining_donation;
                $isPaid = $u->payment_status === 'completed';
                $paid = $isPaid ? $total : 0.0;
                $due = $isPaid ? 0.0 : $total;

                return [
                    'key' => 'joining-' . $u->id,
                    'stream' => 'joining',
                    'stream_label' => 'Joining Donation',
                    'id' => $u->id,
                    'date' => $u->updated_at ?? $u->created_at,
                    'title' => $u->profile?->full_name ?: ($u->employee_id ?: ('User #' . $u->id)),
                    'subtitle' => trim(implode(' · ', array_filter([
                        $u->employee_id,
                        $u->getDesignationLabel(),
                        $u->profile?->phone_number,
                    ]))),
                    'description' => 'Joining donation — ' . $u->getDesignationLabel(),
                    'reference' => $u->employee_id ?: ('EMP-' . $u->id),
                    'total' => $total,
                    'paid' => $paid,
                    'due' => $due,
                    'status' => $isPaid ? 'paid' : 'pending',
                    'method' => $this->methodLabel($u->payment_reference, null),
                    'gateway' => str_starts_with((string) $u->payment_reference, 'Razorpay') ? 'Razorpay' : 'Manual / Office',
                    'payment_id' => null,
                    'link' => $canViewUser ? route('users.show', $u->id) : null,
                    'link_label' => 'Member',
                ];
            });
    }

    private function medicineRows(): Collection
    {
        return MedicineDistribution::with('patient')
            ->where(function ($q) {
                $q->where('final_amount', '>', 0)
                    ->orWhere('amount_paid', '>', 0)
                    ->orWhere('due_amount', '>', 0);
            })
            ->latest('created_at')
            ->get()
            ->map(function (MedicineDistribution $m) {
                $total = (float) $m->final_amount;
                $paid = (float) $m->amount_paid;
                $due = (float) $m->due_amount;

                return [
                    'key' => 'medicine-' . $m->id,
                    'stream' => 'medicine',
                    'stream_label' => 'Medicine',
                    'id' => $m->id,
                    'date' => $m->created_at,
                    'title' => $m->patient?->full_name ?: ('Patient #' . $m->patient_id),
                    'subtitle' => $m->patient?->phone_number,
                    'description' => 'Medicine dispense bill #' . $m->id,
                    'reference' => 'MED-' . str_pad((string) $m->id, 4, '0', STR_PAD_LEFT),
                    'total' => $total,
                    'paid' => $paid,
                    'due' => $due,
                    'status' => $this->resolveStatus($total, $paid, $due),
                    'method' => $this->methodLabel($m->payment_method, $m->razorpay_payment_id),
                    'gateway' => $m->razorpay_payment_id ? 'Razorpay' : 'Manual / Office',
                    'payment_id' => $m->razorpay_payment_id,
                    'link' => route('medicine.invoice', $m->id),
                    'link_label' => 'Invoice',
                ];
            });
    }

    private function pathologyRows(): Collection
    {
        $canViewPatient = Auth::user()?->hasPermission('patients.view');

        return PathologyTest::with('patient')
            ->where(function ($q) {
                $q->where('final_amount', '>', 0)
                    ->orWhere('amount_paid', '>', 0)
                    ->orWhere('due_amount', '>', 0);
            })
            ->latest('created_at')
            ->get()
            ->map(function (PathologyTest $p) use ($canViewPatient) {
                $total = (float) $p->final_amount;
                $paid = (float) $p->amount_paid;
                $due = (float) $p->due_amount;

                return [
                    'key' => 'pathology-' . $p->id,
                    'stream' => 'pathology',
                    'stream_label' => 'Pathology',
                    'id' => $p->id,
                    'date' => $p->date ?? $p->created_at,
                    'title' => $p->patient?->full_name ?: ('Patient #' . $p->patient_id),
                    'subtitle' => $p->patient?->phone_number,
                    'description' => 'Pathology test — ' . $p->test_name,
                    'reference' => 'PATH-' . str_pad((string) $p->id, 4, '0', STR_PAD_LEFT),
                    'total' => $total,
                    'paid' => $paid,
                    'due' => $due,
                    'status' => $this->resolveStatus($total, $paid, $due),
                    'method' => $this->methodLabel($p->payment_method, $p->razorpay_payment_id),
                    'gateway' => $p->razorpay_payment_id ? 'Razorpay' : 'Manual / Office',
                    'payment_id' => $p->razorpay_payment_id,
                    'link' => $canViewPatient ? route('patients.show', $p->patient_id) : null,
                    'link_label' => 'Patient',
                ];
            });
    }

    private function razorpayRows(): Collection
    {
        if (!Schema::hasTable('razorpay_transactions')) {
            return collect();
        }

        return RazorpayTransaction::query()->latest('created_at')->get()->map(function (RazorpayTransaction $t) {
            $status = in_array($t->status, ['paid', 'failed'], true) ? $t->status : 'pending';
            $amount = (float) $t->amount;

            return [
                'key' => 'razorpay-' . $t->id,
                'stream' => 'razorpay',
                'stream_label' => 'Razorpay',
                'id' => $t->id,
                'date' => $t->paid_at ?? $t->created_at,
                'title' => $t->payer_name ?: 'Razorpay Payer',
                'subtitle' => trim(implode(' · ', array_filter([$t->payer_email, $t->payer_phone]))),
                'description' => 'Razorpay order — ' . ucfirst(str_replace('_', ' ', (string) $t->purpose)),
                'reference' => $t->order_id,
                'total' => $amount,
                'paid' => $t->status === 'paid' ? $amount : 0.0,
                'due' => $t->status === 'paid' ? 0.0 : $amount,
                'status' => $status,
                'method' => $this->methodLabel($t->payment_method, $t->payment_id),
                'gateway' => 'Razorpay',
                'payment_id' => $t->payment_id,
                'link' => null,
                'link_label' => null,
            ];
        });
    }

    private function resolveStatus(float $total, float $paid, float $due): string
    {
        if ($due > 0.009) {
            return $paid > 0.009 ? 'partial' : 'pending';
        }
        if ($paid > 0.009 || $total <= 0.009) {
            return 'paid';
        }
        return 'pending';
    }

    private function methodLabel(?string $method, ?string $paymentId): string
    {
        $raw = trim((string) $method);

        if ($raw === '') {
            return $paymentId ? 'Razorpay' : '—';
        }
        if (stripos($raw, 'razorpay') !== false) {
            return 'Razorpay';
        }
        if (stripos($raw, 'coupon') !== false) {
            return 'Coupon';
        }

        $map = [
            'cash' => 'Cash',
            'upi' => 'UPI',
            'card' => 'Card',
            'netbanking' => 'Netbanking',
            'wallet' => 'Wallet',
            'bank_transfer' => 'Bank Transfer',
            'cheque' => 'Cheque',
            'dd' => 'Demand Draft',
            'razorpay' => 'Razorpay',
            'other' => 'Other',
        ];

        $key = strtolower($raw);
        if (isset($map[$key])) {
            return $map[$key];
        }

        // Strings like "UPI (Ref: ...)" — take the leading token.
        foreach ($map as $k => $label) {
            if (str_starts_with($key, $k)) {
                return $label;
            }
        }

        return \Illuminate\Support\Str::limit($raw, 30);
    }
}
