<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Public website membership applications (hforg.in/membership/apply).
     *
     * One row per online join attempt. On successful Razorpay payment the
     * PaymentFinalizerService converts the application into a premium member
     * Survey (is_member=true) owned by the "Website Membership" system user,
     * and emails the member their PDF card + receipt.
     *
     * Additive only — no existing table/column is touched.
     */
    public function up(): void
    {
        if (!Schema::hasTable('membership_applications')) {
            Schema::create('membership_applications', function (Blueprint $table) {
                $table->id();

                // Applicant details (mirrors the member Survey fields)
                $table->string('full_name');
                $table->string('relative_name')->nullable();
                $table->integer('age');
                $table->string('gender', 20);
                $table->string('phone_number', 15)->index();
                $table->string('email')->nullable()->index();
                $table->text('address');
                $table->string('pin', 6);
                $table->string('aadhar_number', 12)->nullable()->index();
                $table->string('pan_number', 10)->nullable();
                $table->string('blood_group', 5)->nullable();
                $table->string('district')->nullable();
                $table->string('block')->nullable();
                $table->string('gp')->nullable();
                $table->string('landmark')->nullable();
                $table->text('past_diseases')->nullable();
                $table->text('health_issues')->nullable();
                $table->string('insurance_loan_req')->nullable();

                // Payment / lifecycle
                $table->string('status')->default('pending')->index()
                    ->comment('pending | paid | failed');
                $table->decimal('amount', 10, 2)->default(200);
                $table->string('razorpay_order_id')->nullable()->unique();
                $table->string('razorpay_payment_id')->nullable()->unique();
                $table->string('payment_method')->nullable();
                $table->timestamp('paid_at')->nullable();

                // Created member record (set once payment is finalized)
                $table->foreignId('survey_id')->nullable()->constrained('surveys')->nullOnDelete();
                $table->string('source')->default('website');

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_applications');
    }
};
