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
        if (!Schema::hasColumn('users', 'scout_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('scout_code', 24)->nullable()->unique()->after('google_id');
            });
        }

        Schema::table('vendor_profiles', function (Blueprint $table) {
            if (!Schema::hasColumn('vendor_profiles', 'contact_phone')) {
                $table->string('contact_phone', 40)->nullable()->after('location');
            }
            if (!Schema::hasColumn('vendor_profiles', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('contact_phone');
            }
            if (!Schema::hasColumn('vendor_profiles', 'website_or_social')) {
                $table->string('website_or_social')->nullable()->after('contact_email');
            }
            if (!Schema::hasColumn('vendor_profiles', 'submitted_by_freelancer_id')) {
                $table->unsignedBigInteger('submitted_by_freelancer_id')->nullable()->index()->after('user_id');
            }
            if (!Schema::hasColumn('vendor_profiles', 'proof_code')) {
                $table->string('proof_code', 32)->nullable()->unique()->after('is_verified');
            }
            if (!Schema::hasColumn('vendor_profiles', 'claim_token')) {
                $table->string('claim_token', 64)->nullable()->unique()->after('proof_code');
            }
            if (!Schema::hasColumn('vendor_profiles', 'claimed_at')) {
                $table->timestamp('claimed_at')->nullable()->after('claim_token');
            }
            if (!Schema::hasColumn('vendor_profiles', 'onboarding_status')) {
                $table->string('onboarding_status', 32)->default('approved')->after('claimed_at');
            }
            if (!Schema::hasColumn('vendor_profiles', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('onboarding_status');
            }
        });

        Schema::table('events', function (Blueprint $table) {
            if (!Schema::hasColumn('events', 'submitted_by_freelancer_id')) {
                $table->unsignedBigInteger('submitted_by_freelancer_id')->nullable()->index()->after('user_id');
            }
            if (!Schema::hasColumn('events', 'organizer_email')) {
                $table->string('organizer_email')->nullable()->after('submitted_by_freelancer_id');
            }
            if (!Schema::hasColumn('events', 'proof_code')) {
                $table->string('proof_code', 32)->nullable()->unique()->after('tracking_access_token');
            }
            if (!Schema::hasColumn('events', 'claim_token')) {
                $table->string('claim_token', 64)->nullable()->unique()->after('proof_code');
            }
            if (!Schema::hasColumn('events', 'claimed_at')) {
                $table->timestamp('claimed_at')->nullable()->after('claim_token');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'freelancer_id')) {
                $table->unsignedBigInteger('freelancer_id')->nullable()->index()->after('promoter_commission');
            }
            if (!Schema::hasColumn('payments', 'freelancer_commission')) {
                $table->decimal('freelancer_commission', 10, 2)->default(0)->after('freelancer_id');
            }
        });

        if (!Schema::hasTable('freelancer_earnings')) {
            Schema::create('freelancer_earnings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('freelancer_id')->index();
                $table->string('source_type', 40); // vendor_bonus, paid_event_bonus, ticket_commission
                $table->unsignedBigInteger('vendor_profile_id')->nullable()->index();
                $table->unsignedBigInteger('event_id')->nullable()->index();
                $table->unsignedBigInteger('payment_id')->nullable()->index();
                $table->decimal('amount', 10, 2);
                $table->string('status', 32)->default('approved'); // approved, revoked
                $table->string('description');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('freelancer_earnings');

        $dropIfPresent = function (string $table, array $columns): void {
            $existing = array_values(array_filter($columns, fn ($col) => Schema::hasColumn($table, $col)));
            if ($existing !== []) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn($existing));
            }
        };

        $dropIfPresent('payments', ['freelancer_id', 'freelancer_commission']);
        $dropIfPresent('events', ['submitted_by_freelancer_id', 'organizer_email', 'proof_code', 'claim_token', 'claimed_at']);
        $dropIfPresent('vendor_profiles', [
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
        $dropIfPresent('users', ['scout_code']);
    }
};
