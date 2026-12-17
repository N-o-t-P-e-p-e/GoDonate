<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\InspectionStatus;
use App\Enums\InventoryStatus;
use App\Enums\ItemCondition;
use App\Enums\RoleName;
use App\Enums\ShippingMethod;
use App\Enums\ShippingStatus;
use App\Enums\DonationSubmissionStatus;
use App\Models\Donation;
use App\Models\DonationItem;
use App\Models\Event;
use App\Models\EventRequirement;
use App\Models\Foundation;
use App\Models\InventoryItem;
use App\Models\InventoryTransaction;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\AllocationService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllocationAndDoubleAllocationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_atomic_allocation_prevents_double_allocation_and_negative_stock(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $donor = User::create(['name' => 'Donor', 'email' => 'donor@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner = User::create(['name' => 'Owner', 'email' => 'owner@test.id', 'password' => bcrypt('password'), 'status' => 'active']);

        $cat = ItemCategory::create(['name' => 'Pendidikan', 'slug' => 'pendidikan', 'is_active' => true]);
        $hub = Warehouse::create(['code' => 'HUB-01', 'name' => 'Hub', 'type' => 'hub', 'address' => 'Jl', 'city' => 'JKT', 'province' => 'DKI', 'status' => 'active']);

        $foundation = Foundation::create([
            'owner_user_id' => $owner->id,
            'name' => 'Yayasan Test',
            'slug' => 'yayasan-test',
            'description' => 'Desc',
            'email' => 'y@test.id',
            'phone' => '0812',
            'address' => 'Jl',
            'city' => 'Kupang',
            'province' => 'NTT',
            'verification_status' => FoundationStatus::APPROVED,
        ]);

        $event1 = Event::create([
            'foundation_id' => $foundation->id,
            'created_by' => $owner->id,
            'title' => 'Event Satu',
            'slug' => 'event-satu',
            'description' => 'Desc',
            'objectives' => 'Obj',
            'category_id' => $cat->id,
            'beneficiary_count' => 50,
            'registration_start' => now(),
            'registration_end' => now()->addDays(10),
            'status' => EventStatus::PUBLISHED,
        ]);
        $req1 = EventRequirement::create([
            'event_id' => $event1->id,
            'item_category_id' => $cat->id,
            'item_name' => 'Buku',
            'quantity_target' => 20,
            'minimum_condition' => ItemCondition::GOOD,
            'priority' => 'urgent',
            'unit' => 'pcs',
        ]);

        $event2 = Event::create([
            'foundation_id' => $foundation->id,
            'created_by' => $owner->id,
            'title' => 'Event Dua',
            'slug' => 'event-dua',
            'description' => 'Desc',
            'objectives' => 'Obj',
            'category_id' => $cat->id,
            'beneficiary_count' => 50,
            'registration_start' => now(),
            'registration_end' => now()->addDays(10),
            'status' => EventStatus::PUBLISHED,
        ]);
        $req2 = EventRequirement::create([
            'event_id' => $event2->id,
            'item_category_id' => $cat->id,
            'item_name' => 'Buku',
            'quantity_target' => 20,
            'minimum_condition' => ItemCondition::GOOD,
            'priority' => 'high',
            'unit' => 'pcs',
        ]);

        $donation = Donation::create([
            'reference_code' => 'GD-ALLOC-01',
            'donor_id' => $donor->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => ShippingStatus::INSPECTED,
            'submission_status' => DonationSubmissionStatus::APPROVED,
        ]);
        $donItem = DonationItem::create([
            'donation_id' => $donation->id,
            'category_id' => $cat->id,
            'name' => 'Buku',
            'description' => 'Buku bagus',
            'quantity_declared' => 20,
            'quantity_actual' => 20,
            'condition' => ItemCondition::GOOD,
            'unit' => 'pcs',
            'inspection_status' => InspectionStatus::PASSED,
        ]);
        $inv = InventoryItem::create([
            'inventory_code' => 'INV-ALLOC-01',
            'donation_item_id' => $donItem->id,
            'category_id' => $cat->id,
            'warehouse_id' => $hub->id,
            'item_name' => 'Buku',
            'condition' => ItemCondition::GOOD,
            'unit' => 'pcs',
            'quantity_received' => 20,
            'quantity_available' => 20,
            'quantity_reserved' => 0,
            'quantity_dispatched' => 0,
            'status' => InventoryStatus::AVAILABLE,
            'received_at' => now(),
        ]);

        /** @var AllocationService $service */
        $service = app(AllocationService::class);

        // Allocate 15 of 20 to Event 1
        $service->allocate($event1, [[
            'inventory_item_id' => $inv->id,
            'event_requirement_id' => $req1->id,
            'quantity' => 15,
        ]], $admin);

        $inv->refresh();
        $this->assertEquals(5, $inv->quantity_available);
        $this->assertEquals(15, $inv->quantity_reserved);
        $this->assertEquals(InventoryStatus::PARTIALLY_ALLOCATED, $inv->status);

        // Attempting to allocate 10 (exceeding remaining 5) to Event 2 MUST throw DomainException & roll back!
        $this->expectException(DomainException::class);
        try {
            $service->allocate($event2, [[
                'inventory_item_id' => $inv->id,
                'event_requirement_id' => $req2->id,
                'quantity' => 10,
            ]], $admin);
        } finally {
            $inv->refresh();
            $this->assertEquals(5, $inv->quantity_available);
            $this->assertEquals(15, $inv->quantity_reserved);
            $this->assertEquals(1, InventoryTransaction::where('transaction_type', 'RESERVE')->count());
        }
    }
}

