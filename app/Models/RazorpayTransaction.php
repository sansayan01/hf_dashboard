<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RazorpayTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'purpose',
        'subject_type',
        'subject_id',
        'order_id',
        'payment_id',
        'amount',
        'currency',
        'status',
        'payment_method',
        'payer_name',
        'payer_email',
        'payer_phone',
        'meta',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'meta' => 'array',
        'paid_at' => 'datetime',
    ];

    public const PURPOSES = [
        'membership',
        'joining',
        'medicine',
        'pathology',
        'medicine_due',
        'donation',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }
}
