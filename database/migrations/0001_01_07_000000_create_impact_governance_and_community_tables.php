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

        Schema::create('impact_reports', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('event_id')->unique()->constrained('events');
            $table->foreignUuid('foundation_id')->constrained('foundations');
            $table->date('execution_date')->nullable();
            $table->integer('beneficiaries_reached')->default(0);
            $table->integer('items_distributed')->default(0);
            $table->text('report_summary');
            $table->text('challenges')->nullable();
            $table->text('outcome');
            $table->text('testimonial')->nullable();
            $table->string('status', 30)->default('submitted')->index();
            $table->text('review_notes')->nullable();
            $table->timestampTz('submitted_at')->nullable();
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->timestampsTz();
        });

        Schema::create('impact_report_media', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('impact_report_id')->constrained('impact_reports')->cascadeOnDelete();
            $table->string('media_path');
            $table->string('media_type', 30)->default('image');
            $table->text('caption')->nullable();
            $table->timestampsTz();
        });

        Schema::create('notifications', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete()->index();
            $table->string('type', 60);
            $table->string('title');
            $table->text('message');
            $table->jsonb('data')->nullable();
            $table->timestampTz('read_at')->nullable();
            $table->timestampTz('created_at');
        });

        Schema::create('audit_logs', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80);
            $table->string('entity_type', 60)->index();
            $table->uuid('entity_id')->nullable();
            $table->jsonb('old_values')->nullable();
            $table->jsonb('new_values')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->timestampTz('created_at');
        });

        Schema::create('saved_items', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('saveable_type', 40);
            $table->uuid('saveable_id');
            $table->timestampTz('created_at');

            $table->unique(['user_id', 'saveable_type', 'saveable_id']);
        });

        Schema::create('stories', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('author_id')->constrained('users');
            $table->foreignUuid('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->foreignUuid('foundation_id')->nullable()->constrained('foundations')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 50)->default('impact');
            $table->text('excerpt');
            $table->text('body');
            $table->string('cover_image')->nullable();
            $table->string('status', 30)->default('published')->index();
            $table->timestampTz('published_at')->nullable();
            $table->timestampsTz();
        });

        Schema::create('complaints', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('reporter_id')->constrained('users');
            $table->string('entity_type', 40);
            $table->uuid('entity_id')->nullable();
            $table->string('category', 80);
            $table->string('subject');
            $table->text('description');
            $table->string('status', 30)->default('open')->index();
            $table->text('resolution_notes')->nullable();
            $table->foreignUuid('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
        });

        if ($isPgsql) {
            DB::statement('ALTER TABLE impact_reports ADD CONSTRAINT chk_impact_reports_counts CHECK (beneficiaries_reached >= 0 AND items_distributed >= 0)');
            DB::statement("ALTER TABLE impact_reports ADD CONSTRAINT chk_impact_reports_status CHECK (status IN ('draft', 'submitted', 'under_review', 'revision_required', 'approved', 'rejected'))");
            DB::statement("ALTER TABLE stories ADD CONSTRAINT chk_stories_status CHECK (status IN ('draft', 'published', 'archived'))");
            DB::statement("ALTER TABLE complaints ADD CONSTRAINT chk_complaints_status CHECK (status IN ('open', 'in_progress', 'resolved', 'dismissed'))");
            DB::statement('CREATE INDEX idx_notifications_unread ON notifications (user_id, created_at DESC) WHERE read_at IS NULL');
            DB::statement('CREATE INDEX idx_audit_logs_new_values_gin ON audit_logs USING GIN (new_values)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('stories');
        Schema::dropIfExists('saved_items');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('impact_report_media');
        Schema::dropIfExists('impact_reports');
    }
};
