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
        Schema::table('events', function (Blueprint $table) {
            $table->string('category')->nullable()->index()->after('title');
            $table->text('description')->nullable()->after('category');
            $table->string('timezone', 64)->default('UTC')->after('event_date');
            $table->string('currency', 10)->default('NGN')->after('payment_status');
            $table->boolean('is_featured')->default(false)->index()->after('is_suspended');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn([
                'category',
                'description',
                'timezone',
                'currency',
                'is_featured',
            ]);
        });
    }
};
