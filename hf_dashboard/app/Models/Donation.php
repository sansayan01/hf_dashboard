<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'pan_number',
        'amount',
        'message',
        'notes',
        'status',
        'source',
        'razorpay_order_id',
        'razorpay_payment_id',
        'receipt_number',
        'recorded_by',
        'payment_method',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public const STATUSES = [
        'paid' => 'Paid',
        'pending' => 'Pending (not completed)',
        'failed' => 'Failed',
    ];

    public const SOURCES = [
        'website' => 'Website (Online)',
        'offline' => 'Offline / Office',
    ];

    public const PAYMENT_METHODS = [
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

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function donorName(): string
    {
        return $this->name ?: 'Website visitor';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function sourceLabel(): string
    {
        return self::SOURCES[$this->source] ?? ucfirst((string) $this->source);
    }

    public function paymentMethodLabel(): string
    {
        if (!$this->payment_method) {
            return '—';
        }

        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst((string) $this->payment_method);
    }

    /**
     * Next receipt / challan number: HF-DON-2026-0001
     */
    public static function generateReceiptNumber(): string
    {
        $prefix = 'HF-DON-' . now()->year . '-';

        $last = static::where('receipt_number', 'like', $prefix . '%')
            ->orderByDesc('receipt_number')
            ->value('receipt_number');

        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
