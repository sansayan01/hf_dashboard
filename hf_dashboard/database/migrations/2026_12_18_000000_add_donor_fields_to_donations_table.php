<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Donation record fields for the dashboard Donations module:
     * - source: website (online) or offline (office / field collection)
     * - address / pan_number: needed for 80G receipt details
     * - receipt_number: unique challan number for paid donations
     * - notes: internal follow-up remarks
     * - recorded_by: dashboard user who entered an offline donation
     *
     * Additive only — existing website donation rows get source = 'website'.
     */
    public function up(): void
    {
        // Fresh environments (e.g. staging) may not have the donations table yet.
        if (!Schema::hasTable('donations')) {
            Schema::create('donations', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->text('address')->nullable();
                $table->string('pan_number', 10)->nullable();
                $table->decimal('amount', 12, 2);
                $table->text('message')->nullable();
                $table->text('notes')->nullable();
                $table->string('status')->default('pending')->index()
                    ->comment('pending | paid | failed');
                $table->string('source')->default('website')->index();
                $table->string('razorpay_order_id')->nullable()->unique();
                $table->string('razorpay_payment_id')->nullable()->unique();
                $table->string('receipt_number')->nullable()->unique();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->string('payment_method')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('donations', function (Blueprint $table) {
            if (!Schema::hasColumn('donations', 'source')) {
                $table->string('source')->default('website')->index()->after('status');
            }
            if (!Schema::hasColumn('donations', 'address')) {
                $table->text('address')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('donations', 'pan_number')) {
                $table->string('pan_number', 10)->nullable()->after('address');
            }
            if (!Schema::hasColumn('donations', 'receipt_number')) {
                $table->string('receipt_number')->nullable()->unique()->after('razorpay_payment_id');
            }
            if (!Schema::hasColumn('donations', 'notes')) {
                $table->text('notes')->nullable()->after('message');
            }
            if (!Schema::hasColumn('donations', 'recorded_by')) {
                $table->foreignId('recorded_by')->nullable()->after('receipt_number')
                    ->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('donations')) {
            return;
        }

        $hasRecordedBy = Schema::hasColumn('donations', 'recorded_by');
        $hasReceiptNumber = Schema::hasColumn('donations', 'receipt_number');
        $plainColumns = array_values(array_filter(
            ['source', 'address', 'pan_number', 'notes'],
            fn ($col) => Schema::hasColumn('donations', $col)
        ));

        if ($hasRecordedBy || $hasReceiptNumber || $plainColumns) {
            Schema::table('donations', function (Blueprint $table) use ($hasRecordedBy, $hasReceiptNumber, $plainColumns) {
                if ($hasRecordedBy) {
                    $table->dropConstrainedForeignId('recorded_by');
                }
                if ($hasReceiptNumber) {
                    $table->dropUnique(['receipt_number']);
                }
                if ($hasReceiptNumber) {
                    $plainColumns[] = 'receipt_number';
                }
                if ($plainColumns) {
                    $table->dropColumn($plainColumns);
                }
            });
        }
    }
};
