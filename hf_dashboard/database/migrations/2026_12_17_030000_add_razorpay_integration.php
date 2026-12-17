<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Razorpay integration:
     * - razorpay_transactions: one audit row per Razorpay order (all purposes)
     * - donations: public website donations (hforg.in/donate)
     * - razorpay_order_id / razorpay_payment_id on the existing payment tables
     *
     * Only NEW tables/columns are added. No existing column/table is touched.
     */
    public function up(): void
    {
        if (!Schema::hasTable('razorpay_transactions')) {
            Schema::create('razorpay_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                    ->comment('Dashboard user who initiated the payment (null for public donations)');
                $table->string('purpose')->index()
                    ->comment('membership | joining | medicine | pathology | medicine_due | donation');
                $table->string('subject_type')->nullable();
                $table->unsignedBigInteger('subject_id')->nullable();
                $table->string('order_id')->unique();
                $table->string('payment_id')->nullable()->unique();
                $table->decimal('amount', 12, 2);
                $table->char('currency', 3)->default('INR');
                $table->string('status')->default('created')->index()
                    ->comment('created | paid | failed | refunded');
                $table->string('payment_method')->nullable()
                    ->comment('upi | card | netbanking | wallet | etc (from Razorpay)');
                $table->string('payer_name')->nullable();
                $table->string('payer_email')->nullable();
                $table->string('payer_phone')->nullable();
                $table->json('meta')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->index(['purpose', 'subject_id']);
            });
        }

        if (!Schema::hasTable('donations')) {
            Schema::create('donations', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable();
                $table->string('email')->nullable();
                $table->string('phone')->nullable();
                $table->decimal('amount', 12, 2);
                $table->text('message')->nullable();
                $table->string('status')->default('pending')->index()
                    ->comment('pending | paid | failed');
                $table->string('razorpay_order_id')->nullable()->unique();
                $table->string('razorpay_payment_id')->nullable()->unique();
                $table->string('payment_method')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        $columns = [
            'surveys',
            'users',
            'medicine_distributions',
            'pathology_tests',
        ];

        foreach ($columns as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (!Schema::hasColumn($tableName, 'razorpay_order_id')) {
                    $table->string('razorpay_order_id')->nullable()->index();
                }
                if (!Schema::hasColumn($tableName, 'razorpay_payment_id')) {
                    $table->string('razorpay_payment_id')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['surveys', 'users', 'medicine_distributions', 'pathology_tests'] as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            $drop = [];
            if (Schema::hasColumn($tableName, 'razorpay_order_id')) {
                $drop[] = 'razorpay_order_id';
            }
            if (Schema::hasColumn($tableName, 'razorpay_payment_id')) {
                $drop[] = 'razorpay_payment_id';
            }

            if ($drop) {
                Schema::table($tableName, function (Blueprint $table) use ($drop) {
                    $table->dropColumn($drop);
                });
            }
        }

        Schema::dropIfExists('donations');
        Schema::dropIfExists('razorpay_transactions');
    }
};
