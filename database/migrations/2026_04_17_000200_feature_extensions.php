<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('allowed_email_domain')->nullable()->after('name');
        });

        Schema::table('skill_matrices', function (Blueprint $table) {
            $table->timestampTz('self_assessment_deadline_at')->nullable()->after('is_active');
            $table->timestampTz('booking_deadline_at')->nullable()->after('self_assessment_deadline_at');
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->timestampTz('reminded_at')->nullable()->after('self_assessment_completed_at');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->timestamp('revoked_at')->nullable()->after('accepted_at');
            $table->string('accepted_ip', 45)->nullable()->after('revoked_at');
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('allowed_email_domain');
        });

        Schema::table('skill_matrices', function (Blueprint $table) {
            $table->dropColumn(['self_assessment_deadline_at', 'booking_deadline_at']);
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->dropColumn('reminded_at');
        });

        Schema::table('invitations', function (Blueprint $table) {
            $table->dropColumn(['revoked_at', 'accepted_ip']);
        });
    }
};
