<?php

namespace Tests\Feature;

use App\Enums\DonationSubmissionStatus;
use App\Enums\InspectionStatus;
use App\Enums\ItemCondition;
use App\Enums\RoleName;
use App\Enums\ShippingMethod;
use App\Enums\ShippingStatus;
use App\Models\Donation;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationToInventoryWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_donation_approval_receipt_and_inspection_creates_inventory_and_rejects_unfit_items(): void
    {
        $donor = User::create(['name' => 'Donor', 'email' => 'donor@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $donor->assignRole(RoleName::DONOR);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $operator = User::create(['name' => 'Warehouse Op', 'email' => 'wh@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $operator->assignRole(RoleName::WAREHOUSE_OPERATOR);

        $cat = ItemCategory::create(['name' => 'Pendidikan', 'slug' => 'pendidikan', 'is_active' => true]);
        $hub = Warehouse::create(['code' => 'HUB-01', 'name' => 'Hub Jakarta', 'type' => 'hub', 'address' => 'Jl. Hub', 'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'status' => 'active']);

        // 1. Donor submits donation
        $this->actingAs($donor)->post(route('donor.donations.store'), [
            'category_id' => $cat->id,
            'item_name' => 'Buku Pelajaran Matematika',
            'description' => 'Buku kelas 4-6 SD dalam kondisi rapi.',
            'quantity_declared' => 25,
            'unit' => 'eksemplar',
            'condition' => ItemCondition::GOOD->value,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB->value,
            'warehouse_id' => $hub->id,
            'donor_city' => 'Bandung',
            'donor_province' => 'Jawa Barat',
        ])->assertRedirect();

        $donation = Donation::with('items')->firstOrFail();
        $this->assertEquals(DonationSubmissionStatus::PENDING_REVIEW, $donation->submission_status);
        $this->assertEquals(0, InventoryItem::count());

        // 2. Admin approves donation -> still NOT in inventory until physical inspection!
        $this->actingAs($admin)->post(route('admin.verifications.donation', $donation), [
            'status' => DonationSubmissionStatus::APPROVED->value,
            'notes' => 'Silakan kirim ke Hub.',
        ])->assertRedirect();

        $donation->refresh();
        $this->assertEquals(DonationSubmissionStatus::APPROVED, $donation->submission_status);
        $this->assertEquals(ShippingStatus::WAITING_SHIPMENT, $donation->shipping_status);
        $this->assertEquals(0, InventoryItem::count());

        // 3. Donor submits shipping resi
        $this->actingAs($donor)->post(route('donor.donations.tracking', $donation), [
            'courier_name' => 'JNE',
            'tracking_number' => 'RESI-12345',
        ])->assertRedirect();
        $this->assertEquals(ShippingStatus::IN_TRANSIT, $donation->fresh()->shipping_status);

        // 4. Warehouse confirms physical receipt
        $this->actingAs($operator)->post(route('warehouse.incoming.receive', $donation), [
            'warehouse_id' => $hub->id,
        ])->assertRedirect();
        $this->assertEquals(ShippingStatus::RECEIVED_AT_HUB, $donation->fresh()->shipping_status);

        // 5. Warehouse inspects item (20 of 25 passed -> partial)
        $item = $donation->items->first();
        $this->actingAs($operator)->post(route('warehouse.inspections.inspect', $item), [
            'inspection_status' => InspectionStatus::PARTIAL->value,
            'quantity_actual' => 20,
            'warehouse_id' => $hub->id,
            'condition' => ItemCondition::GOOD->value,
            'inspection_notes' => '5 buku rusak air, 20 buku layak.',
        ])->assertRedirect();

        $this->assertEquals(1, InventoryItem::count());
        $inv = InventoryItem::firstOrFail();
        $this->assertEquals(20, $inv->quantity_received);
        $this->assertEquals(20, $inv->quantity_available);
        $this->assertEquals(1, InventoryTransaction::where('transaction_type', 'RECEIVE')->count());

        // 6. Test rejected item NEVER enters inventory
        $rejectedDon = Donation::create([
            'reference_code' => 'GD-REJECT-01',
            'donor_id' => $donor->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => ShippingStatus::RECEIVED_AT_HUB,
            'submission_status' => DonationSubmissionStatus::APPROVED,
            'warehouse_id' => $hub->id,
        ]);
        $rejectedItem = $rejectedDon->items()->create([
            'category_id' => $cat->id,
            'name' => 'Barang Rusak',
            'description' => 'Tidak layak',
            'quantity_declared' => 10,
            'condition' => ItemCondition::FAIR,
            'unit' => 'pcs',
            'inspection_status' => InspectionStatus::PENDING,
        ]);

        $this->actingAs($operator)->post(route('warehouse.inspections.inspect', $rejectedItem), [
            'inspection_status' => InspectionStatus::REJECTED->value,
            'quantity_actual' => 10,
            'inspection_notes' => 'Rusak berat',
        ])->assertRedirect();

        $this->assertEquals(1, InventoryItem::count());
        $this->assertEquals(0, $rejectedItem->fresh()->quantity_actual);
    }
}

