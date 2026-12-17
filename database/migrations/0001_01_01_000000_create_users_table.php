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

        if ($isPgsql) {
            DB::statement('CREATE EXTENSION IF NOT EXISTS "pgcrypto"');
        }

        Schema::create('users', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone', 40)->nullable();
            $table->string('avatar')->nullable();
            $table->timestampTz('email_verified_at')->nullable();
            $table->string('status', 30)->default('active')->index();
            $table->rememberToken();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestampTz('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->text('description')->nullable();
        });

        Schema::create('user_roles', function (Blueprint $table) {
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->primary(['user_id', 'role_id']);
        });

        Schema::create('user_profiles', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('city', 120)->nullable();
            $table->string('province', 120)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->text('bio')->nullable();
            $table->jsonb('skills')->nullable();
            $table->jsonb('notification_preferences')->nullable();
            $table->timestampsTz();
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE users ADD CONSTRAINT chk_users_status CHECK (status IN ('active', 'inactive', 'suspended'))");
            DB::statement('CREATE INDEX idx_user_profiles_skills_gin ON user_profiles USING GIN (skills)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
