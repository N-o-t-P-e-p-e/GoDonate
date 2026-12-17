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

        Schema::create('item_categories', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();
        });

        Schema::create('events', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('foundation_id')->constrained('foundations');
            $table->foreignUuid('created_by')->constrained('users');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->text('objectives');
            $table->text('expected_impact')->nullable();
            $table->text('beneficiary_summary')->nullable();
            $table->string('cover_image')->nullable();
            $table->foreignUuid('category_id')->constrained('item_categories');
            $table->integer('beneficiary_count')->default(0);
            $table->timestampTz('registration_start');
            $table->timestampTz('registration_end');
            $table->date('collection_deadline')->nullable();
            $table->date('distribution_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->text('review_notes')->nullable();
            $table->timestampTz('published_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('event_locations', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('province', 120)->index();
            $table->string('regency', 120);
            $table->string('district', 120);
            $table->string('village', 120);
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('access_notes')->nullable();
            $table->timestampsTz();
        });

        Schema::create('event_requirements', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('event_id')->constrained('events')->cascadeOnDelete();
            $table->foreignUuid('item_category_id')->constrained('item_categories');
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->integer('quantity_target');
            $table->integer('quantity_allocated')->default(0);
            $table->string('minimum_condition', 20)->default('good');
            $table->string('priority', 20)->default('medium')->index();
            $table->string('unit', 40)->default('pcs');
            $table->string('status', 30)->default('open')->index();
            $table->timestampsTz();
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE events ADD CONSTRAINT chk_events_status CHECK (status IN ('draft', 'submitted', 'under_review', 'revision_required', 'approved', 'rejected', 'published', 'completed'))");
            DB::statement('ALTER TABLE events ADD CONSTRAINT chk_events_beneficiary_non_negative CHECK (beneficiary_count >= 0)');
            DB::statement('ALTER TABLE event_requirements ADD CONSTRAINT chk_event_requirements_qty CHECK (quantity_target > 0 AND quantity_allocated >= 0)');
            DB::statement("ALTER TABLE event_requirements ADD CONSTRAINT chk_event_requirements_condition CHECK (minimum_condition IN ('new', 'like_new', 'good', 'fair'))");
            DB::statement("ALTER TABLE event_requirements ADD CONSTRAINT chk_event_requirements_priority CHECK (priority IN ('urgent', 'high', 'medium', 'low'))");
            DB::statement("CREATE INDEX idx_events_published_public ON events (published_at DESC) WHERE status IN ('published', 'completed') AND deleted_at IS NULL");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_requirements');
        Schema::dropIfExists('event_locations');
        Schema::dropIfExists('events');
        Schema::dropIfExists('item_categories');
    }
};
