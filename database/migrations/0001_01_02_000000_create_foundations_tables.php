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

        Schema::create('foundations', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('owner_user_id')->constrained('users');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('logo')->nullable();
            $table->smallInteger('established_year')->nullable();
            $table->string('category', 100)->nullable();
            $table->string('email');
            $table->string('phone', 40);
            $table->string('website')->nullable();
            $table->text('address');
            $table->string('city', 120);
            $table->string('province', 120)->index();
            $table->string('operational_area')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('legal_number')->nullable();
            $table->string('verification_status', 30)->default('pending')->index();
            $table->text('verification_notes')->nullable();
            $table->timestampTz('verified_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('foundation_members', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('foundation_id')->constrained('foundations')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role', 40)->default('admin');
            $table->string('status', 30)->default('active');
            $table->timestampTz('joined_at')->nullable();
            $table->timestampsTz();

            $table->unique(['foundation_id', 'user_id']);
        });

        Schema::create('foundation_documents', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('foundation_id')->constrained('foundations')->cascadeOnDelete();
            $table->string('document_type', 60);
            $table->string('original_name')->nullable();
            $table->string('file_path');
            $table->string('verification_status', 30)->default('pending');
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_notes')->nullable();
            $table->timestampTz('uploaded_at');
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE foundations ADD CONSTRAINT chk_foundations_verification_status CHECK (verification_status IN ('draft', 'pending', 'under_review', 'revision_required', 'approved', 'rejected', 'suspended'))");
            DB::statement("ALTER TABLE foundation_members ADD CONSTRAINT chk_foundation_members_status CHECK (status IN ('active', 'inactive', 'invited'))");
            DB::statement("ALTER TABLE foundation_documents ADD CONSTRAINT chk_foundation_documents_status CHECK (verification_status IN ('pending', 'approved', 'rejected', 'revision_required'))");
            DB::statement("CREATE INDEX idx_foundations_approved_active ON foundations (province, name) WHERE verification_status = 'approved' AND deleted_at IS NULL");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('foundation_documents');
        Schema::dropIfExists('foundation_members');
        Schema::dropIfExists('foundations');
    }
};
