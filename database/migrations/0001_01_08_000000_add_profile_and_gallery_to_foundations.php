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

        Schema::table('foundations', function (Blueprint $table) use ($isPgsql): void {
            $table->string('cover_image')->nullable()->after('logo');
            $table->text('mission')->nullable()->after('description');
            if ($isPgsql) {
                $table->jsonb('focus_areas')->nullable()->after('category');
            } else {
                $table->json('focus_areas')->nullable()->after('category');
            }
        });

        Schema::create('foundation_media', function (Blueprint $table) use ($isPgsql): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('foundation_id')->constrained('foundations')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->date('taken_at')->nullable();
            $table->integer('sort_order')->default(0);
            if ($isPgsql) {
                $table->timestampsTz();
            } else {
                $table->timestamps();
            }

            $table->index(['foundation_id', 'sort_order']);
        });

        if ($isPgsql) {
            DB::statement('ALTER TABLE foundation_media ALTER COLUMN id SET DEFAULT gen_random_uuid()');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('foundation_media');

        Schema::table('foundations', function (Blueprint $table): void {
            $table->dropColumn(['cover_image', 'mission', 'focus_areas']);
        });
    }
};
