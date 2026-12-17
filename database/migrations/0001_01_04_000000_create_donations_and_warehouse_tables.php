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

        Schema::create('warehouses', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->string('type', 30)->default('hub');
            $table->text('address');
            $table->string('city', 120);
            $table->string('province', 120);
            $table->string('phone', 40)->nullable();
            $table->string('status', 30)->default('active')->index();
            $table->timestampsTz();
        });

        Schema::create('warehouse_locations', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->string('code', 40);
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->timestampsTz();

            $table->unique(['warehouse_id', 'code']);
        });

        Schema::create('donations', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('reference_code', 50)->unique();
            $table->foreignUuid('donor_id')->constrained('users')->index();
            $table->foreignUuid('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->string('shipping_method', 30)->default('ship_to_hub');
            $table->string('shipping_status', 30)->default('not_shipped')->index();
            $table->string('submission_status', 30)->default('pending_review')->index();
            $table->foreignUuid('warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->string('courier_name', 120)->nullable();
            $table->string('tracking_number', 120)->nullable();
            $table->string('donor_city', 120)->nullable();
            $table->string('donor_province', 120)->nullable();
            $table->text('shipping_notes')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestampTz('submitted_at')->nullable();
            $table->timestampTz('approved_at')->nullable();
            $table->timestampTz('received_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
        });

        Schema::create('donation_items', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('donation_id')->constrained('donations')->cascadeOnDelete();
            $table->foreignUuid('category_id')->constrained('item_categories');
            $table->string('name');
            $table->text('description');
            $table->string('brand_model')->nullable();
            $table->integer('quantity_declared');
            $table->integer('quantity_actual')->nullable();
            $table->string('condition', 20)->default('good');
            $table->string('unit', 40)->default('pcs');
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('dimensions', 120)->nullable();
            $table->string('inspection_status', 30)->default('pending')->index();
            $table->text('inspection_notes')->nullable();
            $table->foreignUuid('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('inspected_at')->nullable();
            $table->timestampsTz();
        });

        Schema::create('donation_item_images', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('donation_item_id')->constrained('donation_items')->cascadeOnDelete();
            $table->string('image_path');
            $table->boolean('is_inspection_photo')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestampsTz();
        });

        Schema::create('inventory_items', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('inventory_code', 50)->unique();
            $table->foreignUuid('donation_item_id')->constrained('donation_items');
            $table->foreignUuid('category_id')->constrained('item_categories')->index();
            $table->foreignUuid('warehouse_id')->constrained('warehouses')->index();
            $table->foreignUuid('warehouse_location_id')->nullable()->constrained('warehouse_locations')->nullOnDelete();
            $table->string('item_name');
            $table->string('condition', 20);
            $table->string('unit', 40)->default('pcs');
            $table->integer('quantity_received');
            $table->integer('quantity_available');
            $table->integer('quantity_reserved')->default(0);
            $table->integer('quantity_dispatched')->default(0);
            $table->string('status', 30)->default('available')->index();
            $table->timestampTz('received_at');
            $table->timestampsTz();
        });

        Schema::create('inventory_transactions', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items');
            $table->string('transaction_type', 20)->index();
            $table->integer('quantity');
            $table->string('reference_type', 60);
            $table->uuid('reference_id')->nullable();
            $table->foreignUuid('performed_by')->constrained('users');
            $table->text('notes')->nullable();
            $table->timestampTz('created_at');
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE warehouses ADD CONSTRAINT chk_warehouses_type CHECK (type IN ('hub', 'drop_off'))");
            DB::statement("ALTER TABLE donations ADD CONSTRAINT chk_donations_shipping_method CHECK (shipping_method IN ('ship_to_hub', 'drop_off', 'scheduled_pickup'))");
            DB::statement("ALTER TABLE donations ADD CONSTRAINT chk_donations_shipping_status CHECK (shipping_status IN ('not_shipped', 'waiting_shipment', 'in_transit', 'received_at_hub', 'inspected'))");
            DB::statement("ALTER TABLE donations ADD CONSTRAINT chk_donations_submission_status CHECK (submission_status IN ('draft', 'pending_review', 'under_review', 'revision_required', 'approved', 'rejected', 'cancelled'))");
            DB::statement('ALTER TABLE donation_items ADD CONSTRAINT chk_donation_items_qty CHECK (quantity_declared > 0 AND (quantity_actual IS NULL OR quantity_actual >= 0))');
            DB::statement("ALTER TABLE donation_items ADD CONSTRAINT chk_donation_items_condition CHECK (condition IN ('new', 'like_new', 'good', 'fair'))");
            DB::statement("ALTER TABLE donation_items ADD CONSTRAINT chk_donation_items_inspection_status CHECK (inspection_status IN ('pending', 'passed', 'partial', 'rejected'))");
            DB::statement('ALTER TABLE inventory_items ADD CONSTRAINT chk_inventory_non_negative CHECK (quantity_received >= 0 AND quantity_available >= 0 AND quantity_reserved >= 0 AND quantity_dispatched >= 0)');
            DB::statement("ALTER TABLE inventory_items ADD CONSTRAINT chk_inventory_status CHECK (status IN ('available', 'partially_allocated', 'reserved', 'dispatched', 'damaged'))");
            DB::statement("ALTER TABLE inventory_transactions ADD CONSTRAINT chk_inventory_tx_type CHECK (transaction_type IN ('RECEIVE', 'RESERVE', 'RELEASE', 'DISPATCH', 'ADJUSTMENT', 'RETURN', 'DAMAGE'))");
            DB::statement('CREATE INDEX idx_inventory_available_matching ON inventory_items (category_id, condition, quantity_available) WHERE quantity_available > 0');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('donation_item_images');
        Schema::dropIfExists('donation_items');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('warehouse_locations');
        Schema::dropIfExists('warehouses');
    }
};
