<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('scout_code', 24)->nullable()->unique()->after('google_id');
        });

        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->string('contact_phone', 40)->nullable()->after('location');
            $table->string('contact_email')->nullable()->after('contact_phone');
            $table->string('website_or_social')->nullable()->after('contact_email');
            $table->foreignId('submitted_by_freelancer_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->string('proof_code', 32)->nullable()->unique()->after('is_verified');
            $table->string('claim_token', 64)->nullable()->unique()->after('proof_code');
            $table->timestamp('claimed_at')->nullable()->after('claim_token');
            $table->string('onboarding_status', 32)->default('approved')->after('claimed_at');
            $table->text('rejection_reason')->nullable()->after('onboarding_status');
        });

        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('submitted_by_freelancer_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->string('organizer_email')->nullable()->after('submitted_by_freelancer_id');
            $table->string('proof_code', 32)->nullable()->unique()->after('tracking_access_token');
            $table->string('claim_token', 64)->nullable()->unique()->after('proof_code');
            $table->timestamp('claimed_at')->nullable()->after('claim_token');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('freelancer_id')->nullable()->after('promoter_commission')->constrained('users')->nullOnDelete();
            $table->decimal('freelancer_commission', 10, 2)->default(0)->after('freelancer_id');
        });

        Schema::create('freelancer_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('freelancer_id')->constrained('users')->cascadeOnDelete();
            $table->string('source_type', 40); // vendor_bonus, paid_event_bonus, ticket_commission
            $table->foreignId('vendor_profile_id')->nullable()->constrained('vendor_profiles')->nullOnDelete();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('status', 32)->default('approved'); // approved, revoked
            $table->string('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freelancer_earnings');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['freelancer_id']);
            $table->dropColumn(['freelancer_id', 'freelancer_commission']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['submitted_by_freelancer_id']);
            $table->dropColumn([
                'submitted_by_freelancer_id',
                'organizer_email',
                'proof_code',
                'claim_token',
                'claimed_at',
            ]);
        });

        Schema::table('vendor_profiles', function (Blueprint $table) {
            $table->dropForeign(['submitted_by_freelancer_id']);
            $table->dropColumn([
                'contact_phone',
                'contact_email',
                'website_or_social',
                'submitted_by_freelancer_id',
                'proof_code',
                'claim_token',
                'claimed_at',
                'onboarding_status',
                'rejection_reason',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('scout_code');
        });
    }
};
