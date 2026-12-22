<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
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
use App\Enums\VolunteerApplicationStatus;
use App\Models\Allocation;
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
use App\Models\VolunteerApplication;
use App\Models\VolunteerCertificate;
use App\Models\VolunteerOpportunity;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StreamlinedDashboardWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_all_five_role_dashboards_render_with_guided_workflow_steps(): void
    {
        $donor = User::create(['name' => 'Donatur', 'email' => 'donor@flow.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $donor->assignRole(RoleName::DONOR);

        $volunteer = User::create(['name' => 'Relawan', 'email' => 'vol@flow.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $volunteer->assignRole(RoleName::VOLUNTEER);

        $owner = User::create(['name' => 'Yayasan', 'email' => 'found@flow.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner->assignRole(RoleName::FOUNDATION_ADMIN);
        $foundation = Foundation::create([
            'owner_user_id' => $owner->id,
            'name' => 'Yayasan Alur Baik',
            'slug' => 'yayasan-alur-baik',
            'description' => 'Desc',
            'email' => 'y@flow.id',
            'phone' => '0812',
            'address' => 'Jl. Damai',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'verification_status' => FoundationStatus::APPROVED,
        ]);
        FoundationMember::create(['foundation_id' => $foundation->id, 'user_id' => $owner->id, 'role' => 'owner', 'status' => 'active']);

        $operator = User::create(['name' => 'Hub Staff', 'email' => 'hub@flow.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $operator->assignRole(RoleName::WAREHOUSE_OPERATOR);

        $admin = User::create(['name' => 'Admin', 'email' => 'admin@flow.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $this->actingAs($donor)->get(route('donor.dashboard'))->assertOk()->assertSee('Alur Donasi Barang Anda');
        $this->actingAs($volunteer)->get(route('volunteer.dashboard'))->assertOk()->assertSee('Alur Menjadi Volunteer');
        $this->actingAs($owner)->get(route('foundation.dashboard'))->assertOk()->assertSee('Alur Operasional Yayasan');
        $this->actingAs($operator)->get(route('warehouse.dashboard'))->assertOk()->assertSee('Alur Kerja Donation Hub');
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Alur Pengelolaan Platform');
    }

    public function test_merged_one_step_workflows_work_end_to_end(): void
    {
        $donor = User::create(['name' => 'Donor', 'email' => 'd@one.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $donor->assignRole(RoleName::DONOR);

        $volunteer = User::create(['name' => 'Volunteer', 'email' => 'v@one.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $volunteer->assignRole(RoleName::VOLUNTEER);

        $owner = User::create(['name' => 'Owner', 'email' => 'f@one.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner->assignRole(RoleName::FOUNDATION_ADMIN);

        $operator = User::create(['name' => 'Warehouse', 'email' => 'w@one.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $operator->assignRole(RoleName::WAREHOUSE_OPERATOR);

        $admin = User::create(['name' => 'Admin', 'email' => 'a@one.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $cat = ItemCategory::create(['name' => 'Pendidikan', 'slug' => 'pendidikan', 'is_active' => true]);
        $hub = Warehouse::create(['code' => 'HUB-ONE', 'name' => 'Hub One', 'type' => 'hub', 'address' => 'Jl. Hub', 'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'status' => 'active']);

        $foundation = Foundation::create([
            'owner_user_id' => $owner->id,
            'name' => 'Yayasan Satu',
            'slug' => 'yayasan-satu',
            'description' => 'Desc',
            'email' => 'satu@org.id',
            'phone' => '0812',
            'address' => 'Jl. Satu',
            'city' => 'Kupang',
            'province' => 'NTT',
            'verification_status' => FoundationStatus::APPROVED,
        ]);
        FoundationMember::create(['foundation_id' => $foundation->id, 'user_id' => $owner->id, 'role' => 'owner', 'status' => 'active']);

        $event = Event::create([
            'foundation_id' => $foundation->id,
            'created_by' => $owner->id,
            'title' => 'Program Cepat',
            'slug' => 'program-cepat',
            'description' => 'Desc',
            'objectives' => 'Obj',
            'category_id' => $cat->id,
            'beneficiary_count' => 40,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(10),
            'status' => EventStatus::PUBLISHED,
        ]);
        $req = EventRequirement::create([
            'event_id' => $event->id,
            'item_category_id' => $cat->id,
            'item_name' => 'Tas Sekolah',
            'quantity_target' => 10,
            'minimum_condition' => ItemCondition::GOOD,
            'unit' => 'pcs',
        ]);

        // 1. Warehouse 1-step Receive & Inspect on an IN_TRANSIT donation
        $donation = Donation::create([
            'reference_code' => 'GD-ONE-01',
            'donor_id' => $donor->id,
            'warehouse_id' => $hub->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => ShippingStatus::IN_TRANSIT,
            'submission_status' => DonationSubmissionStatus::APPROVED,
        ]);
        $donItem = DonationItem::create([
            'donation_id' => $donation->id,
            'category_id' => $cat->id,
            'name' => 'Tas Sekolah',
            'description' => 'Tas baru',
            'quantity_declared' => 10,
            'condition' => ItemCondition::GOOD,
            'unit' => 'pcs',
            'inspection_status' => InspectionStatus::PENDING,
        ]);

        $this->actingAs($operator)->post(route('warehouse.inspections.inspect', $donItem), [
            'inspection_status' => InspectionStatus::PASSED->value,
            'quantity_actual' => 10,
            'warehouse_id' => $hub->id,
            'condition' => ItemCondition::GOOD->value,
        ])->assertRedirect();

        $donation->refresh();
        $this->assertNotNull($donation->received_at);
        $this->assertEquals(ShippingStatus::INSPECTED, $donation->shipping_status);
        $inv = InventoryItem::firstOrFail();
        $this->assertEquals(10, $inv->quantity_available);

        // 2. Admin 1-step Allocate + Auto-Create Shipment
        $this->actingAs($admin)->post(route('admin.allocations.store'), [
            'event_id' => $event->id,
            'event_requirement_id' => $req->id,
            'inventory_item_id' => $inv->id,
            'quantity' => 10,
            'auto_create_shipment' => '1',
        ])->assertRedirect();

        $this->assertEquals(1, Allocation::count());
        $shipment = Shipment::firstOrFail();
        $this->assertEquals(ShipmentStatus::PREPARING, $shipment->status);
        $this->assertEquals(InventoryStatus::RESERVED, $inv->fresh()->status);

        // 3. Foundation 1-step Attendance Verification + Certificate Issuance
        $opp = VolunteerOpportunity::create([
            'event_id' => $event->id,
            'title' => 'Relawan Lapangan',
            'category' => 'logistics',
            'description' => 'Membantu distribusi',
            'slots' => 5,
            'location' => 'Kupang',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDays(2),
            'registration_deadline' => now()->addDays(5),
            'status' => 'open',
        ]);
        $app = VolunteerApplication::create([
            'opportunity_id' => $opp->id,
            'user_id' => $volunteer->id,
            'motivation' => 'Siap membantu',
            'status' => VolunteerApplicationStatus::ACCEPTED,
            'applied_at' => now(),
        ]);

        $this->actingAs($owner)->post(route('foundation.volunteers.attendance', $app), [
            'attendance_status' => AttendanceStatus::VERIFIED->value,
            'hours_logged' => 8,
            'issue_certificate' => '1',
        ])->assertRedirect();

        $this->assertEquals(VolunteerApplicationStatus::COMPLETED, $app->fresh()->status);
        $this->assertEquals(1, VolunteerCertificate::count());
    }
}
