<?php

namespace Tests\Feature;

use App\Enums\AllocationStatus;
use App\Enums\DonationSubmissionStatus;
use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\InspectionStatus;
use App\Enums\InventoryStatus;
use App\Enums\ItemCondition;
use App\Enums\RoleName;
use App\Enums\ShipmentStatus;
use App\Enums\ShippingMethod;
use App\Enums\ShippingStatus;
use App\Models\Allocation;
use App\Models\AllocationItem;
use App\Models\Complaint;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\Event;
use App\Models\EventRequirement;
use App\Models\Foundation;
use App\Models\FoundationMember;
use App\Models\InventoryItem;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\Shipment;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShipmentAndDeliveryConfirmationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_shipment_creation_dispatch_and_foundation_delivery_confirmation_with_discrepancy(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $operator = User::create(['name' => 'Warehouse', 'email' => 'wh@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $operator->assignRole(RoleName::WAREHOUSE_OPERATOR);

        $owner = User::create(['name' => 'Foundation Owner', 'email' => 'fowner@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner->assignRole(RoleName::FOUNDATION_ADMIN);

        $donor = User::create(['name' => 'Donor', 'email' => 'donor@test.id', 'password' => bcrypt('password'), 'status' => 'active']);

        $cat = ItemCategory::create(['name' => 'Elektronik', 'slug' => 'elektronik', 'is_active' => true]);
        $hub = Warehouse::create(['code' => 'HUB-1', 'name' => 'Hub', 'type' => 'hub', 'address' => 'Jl', 'city' => 'JKT', 'province' => 'DKI', 'status' => 'active']);

        $foundation = Foundation::create([
            'owner_user_id' => $owner->id,
            'name' => 'Yayasan Asmat',
            'slug' => 'yayasan-asmat',
            'description' => 'Desc',
            'email' => 'y@asmat.org',
            'phone' => '0812',
            'address' => 'Agats',
            'city' => 'Asmat',
            'province' => 'Papua Selatan',
            'verification_status' => FoundationStatus::APPROVED,
        ]);
        FoundationMember::create(['foundation_id' => $foundation->id, 'user_id' => $owner->id, 'role' => 'owner', 'status' => 'active']);

        $event = Event::create([
            'foundation_id' => $foundation->id,
            'created_by' => $owner->id,
            'title' => 'Laptop Asmat',
            'slug' => 'laptop-asmat',
            'description' => 'Desc',
            'objectives' => 'Obj',
            'category_id' => $cat->id,
            'beneficiary_count' => 30,
            'registration_start' => now(),
            'registration_end' => now()->addDays(10),
            'status' => EventStatus::PUBLISHED,
        ]);
        $req = EventRequirement::create([
            'event_id' => $event->id,
            'item_category_id' => $cat->id,
            'item_name' => 'Laptop',
            'quantity_target' => 5,
            'quantity_allocated' => 5,
            'minimum_condition' => ItemCondition::GOOD,
            'unit' => 'unit',
        ]);

        $don = Donation::create(['reference_code' => 'GD-SHP-01', 'donor_id' => $donor->id, 'shipping_method' => ShippingMethod::DROP_OFF, 'shipping_status' => ShippingStatus::INSPECTED, 'submission_status' => DonationSubmissionStatus::APPROVED]);
        $donItem = DonationItem::create(['donation_id' => $don->id, 'category_id' => $cat->id, 'name' => 'Laptop', 'description' => 'Laptop', 'quantity_declared' => 5, 'quantity_actual' => 5, 'condition' => ItemCondition::GOOD, 'unit' => 'unit', 'inspection_status' => InspectionStatus::PASSED]);
        $inv = InventoryItem::create([
            'inventory_code' => 'INV-SHP-01',
            'donation_item_id' => $donItem->id,
            'category_id' => $cat->id,
            'warehouse_id' => $hub->id,
            'item_name' => 'Laptop',
            'condition' => ItemCondition::GOOD,
            'unit' => 'unit',
            'quantity_received' => 5,
            'quantity_available' => 0,
            'quantity_reserved' => 5,
            'quantity_dispatched' => 0,
            'status' => InventoryStatus::RESERVED,
            'received_at' => now(),
        ]);

        $allocation = Allocation::create([
            'allocation_code' => 'ALC-SHP-01',
            'event_id' => $event->id,
            'foundation_id' => $foundation->id,
            'allocated_by' => $admin->id,
            'status' => AllocationStatus::ALLOCATED,
            'allocated_at' => now(),
        ]);
        AllocationItem::create(['allocation_id' => $allocation->id, 'inventory_item_id' => $inv->id, 'event_requirement_id' => $req->id, 'quantity' => 5]);

        // 1. Admin creates shipment
        $this->actingAs($admin)->post(route('admin.shipments.store', $allocation), [
            'destination_address' => 'Agats, Papua Selatan',
        ])->assertRedirect();

        $shipment = Shipment::firstOrFail();
        $this->assertEquals(ShipmentStatus::PREPARING, $shipment->status);

        // 2. Warehouse dispatches shipment
        $this->actingAs($operator)->post(route('warehouse.shipments.dispatch', $shipment), [
            'courier_name' => 'Cargo Udara',
            'tracking_number' => 'AIR-9901',
        ])->assertRedirect();

        $shipment->refresh();
        $inv->refresh();
        $this->assertEquals(ShipmentStatus::SHIPPED, $shipment->status);
        $this->assertEquals(0, $inv->quantity_reserved);
        $this->assertEquals(5, $inv->quantity_dispatched);

        // 3. Foundation reports discrepancy (4 received instead of 5) -> creates Complaint automatically
        $shipItem = $shipment->items->first();
        $this->actingAs($owner)->post(route('foundation.shipments.confirm', $shipment), [
            'has_discrepancy' => '1',
            'discrepancy_notes' => '1 unit adaptor hilang dalam perjalanan.',
            'received_quantities' => [$shipItem->id => 4],
        ])->assertRedirect();

        $this->assertEquals(ShipmentStatus::DISCREPANCY_REPORTED, $shipment->fresh()->status);
        $this->assertEquals(1, Complaint::count());
    }
}

