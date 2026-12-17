<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $isPgsql = DB::getDriverName() === 'pgsql';

        Schema::create('volunteer_opportunities', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('title');
            $table->string('category', 50)->default('general')->index();
            $table->text('description');
            $table->text('responsibilities')->nullable();
            $table->jsonb('required_skills')->nullable();
            $table->smallInteger('min_age')->nullable();
            $table->text('required_experience')->nullable();
            $table->text('benefits')->nullable();
            $table->integer('slots');
            $table->text('location');
            $table->timestampTz('start_date');
            $table->timestampTz('end_date');
            $table->timestampTz('registration_deadline');
            $table->string('status', 30)->default('open')->index();
            $table->timestampsTz();
        });

        Schema::create('volunteer_applications', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('opportunity_id')->constrained('volunteer_opportunities')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('phone', 40)->nullable();
            $table->text('motivation');
            $table->text('experience')->nullable();
            $table->string('availability')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('status', 30)->default('applied')->index();
            $table->text('review_notes')->nullable();
            $table->timestampTz('applied_at');
            $table->timestampTz('reviewed_at')->nullable();
            $table->timestampsTz();

            $table->unique(['opportunity_id', 'user_id']);
        });

        Schema::create('volunteer_attendances', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('application_id')->unique()->constrained('volunteer_applications')->cascadeOnDelete();
            $table->timestampTz('check_in_at')->nullable();
            $table->timestampTz('check_out_at')->nullable();
            $table->decimal('hours_logged', 6, 2)->default(0);
            $table->string('attendance_status', 30)->default('pending');
            $table->foreignUuid('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestampsTz();
        });

        Schema::create('volunteer_certificates', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('application_id')->unique()->constrained('volunteer_applications')->cascadeOnDelete();
            $table->string('certificate_number', 50)->unique();
            $table->string('certificate_path')->nullable();
            $table->decimal('volunteer_hours', 6, 2);
            $table->foreignUuid('issued_by')->constrained('users');
            $table->timestampTz('issued_at');
            $table->timestampsTz();
        });

        if ($isPgsql) {
            DB::statement('ALTER TABLE volunteer_opportunities ADD CONSTRAINT chk_vol_opp_slots CHECK (slots > 0)');
            DB::statement("ALTER TABLE volunteer_applications ADD CONSTRAINT chk_vol_app_status CHECK (status IN ('applied', 'under_review', 'accepted', 'waitlisted', 'rejected', 'withdrawn', 'completed', 'no_show'))");
            DB::statement('ALTER TABLE volunteer_attendances ADD CONSTRAINT chk_vol_att_hours CHECK (hours_logged >= 0)');
            DB::statement("ALTER TABLE volunteer_attendances ADD CONSTRAINT chk_vol_att_status CHECK (attendance_status IN ('pending', 'present', 'verified', 'absent'))");
            DB::statement('ALTER TABLE volunteer_certificates ADD CONSTRAINT chk_vol_cert_hours CHECK (volunteer_hours >= 0)');
            DB::statement('CREATE INDEX idx_vol_opp_skills_gin ON volunteer_opportunities USING GIN (required_skills)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteer_certificates');
        Schema::dropIfExists('volunteer_attendances');
        Schema::dropIfExists('volunteer_applications');
        Schema::dropIfExists('volunteer_opportunities');
    }
};
