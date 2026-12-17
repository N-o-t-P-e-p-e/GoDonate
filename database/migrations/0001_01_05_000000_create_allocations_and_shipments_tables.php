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

        Schema::create('allocations', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('allocation_code', 50)->unique();
            $table->foreignUuid('event_id')->constrained('events');
            $table->foreignUuid('foundation_id')->constrained('foundations');
            $table->foreignUuid('allocated_by')->constrained('users');
            $table->string('status', 30)->default('allocated')->index();
            $table->text('notes')->nullable();
            $table->timestampTz('allocated_at');
            $table->timestampsTz();
        });

        Schema::create('allocation_items', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('allocation_id')->constrained('allocations')->cascadeOnDelete();
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items');
            $table->foreignUuid('event_requirement_id')->constrained('event_requirements');
            $table->integer('quantity');
            $table->timestampsTz();
        });

        Schema::create('shipments', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->string('shipment_code', 50)->unique();
            $table->foreignUuid('allocation_id')->constrained('allocations');
            $table->foreignUuid('warehouse_id')->constrained('warehouses');
            $table->text('destination_address');
            $table->string('courier_name', 120)->nullable();
            $table->string('tracking_number', 120)->nullable();
            $table->string('status', 30)->default('preparing')->index();
            $table->string('dispatch_evidence_path')->nullable();
            $table->string('receipt_evidence_path')->nullable();
            $table->text('discrepancy_notes')->nullable();
            $table->timestampTz('shipped_at')->nullable();
            $table->timestampTz('delivered_at')->nullable();
            $table->timestampTz('confirmed_at')->nullable();
            $table->foreignUuid('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
        });

        Schema::create('shipment_items', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->foreignUuid('inventory_item_id')->constrained('inventory_items');
            $table->integer('quantity');
            $table->integer('quantity_received')->nullable();
            $table->timestampsTz();
        });

        Schema::create('shipment_events', function (Blueprint $table) use ($isPgsql) {
            $id = $table->uuid('id')->primary();
            if ($isPgsql) {
                $id->default(DB::raw('gen_random_uuid()'));
            }
            $table->foreignUuid('shipment_id')->constrained('shipments')->cascadeOnDelete();
            $table->string('status', 30);
            $table->text('description');
            $table->string('location')->nullable();
            $table->string('evidence_path')->nullable();
            $table->foreignUuid('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('recorded_at');
        });

        if ($isPgsql) {
            DB::statement("ALTER TABLE allocations ADD CONSTRAINT chk_allocations_status CHECK (status IN ('allocated', 'preparing', 'shipped', 'completed', 'cancelled'))");
            DB::statement('ALTER TABLE allocation_items ADD CONSTRAINT chk_allocation_items_qty CHECK (quantity > 0)');
            DB::statement("ALTER TABLE shipments ADD CONSTRAINT chk_shipments_status CHECK (status IN ('preparing', 'ready_to_ship', 'shipped', 'in_transit', 'delivered', 'confirmed_received', 'discrepancy_reported', 'completed'))");
            DB::statement('ALTER TABLE shipment_items ADD CONSTRAINT chk_shipment_items_qty CHECK (quantity > 0 AND (quantity_received IS NULL OR quantity_received >= 0))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_events');
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('allocation_items');
        Schema::dropIfExists('allocations');
    }
};
