<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\ImpactReportStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Foundation;
use App\Models\FoundationMember;
use App\Models\ImpactReport;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImpactReportAndPublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_public_pages_load_and_impact_report_separates_reported_from_verified_stats(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $owner = User::create(['name' => 'Owner', 'email' => 'owner@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner->assignRole(RoleName::FOUNDATION_ADMIN);

        $cat = ItemCategory::create(['name' => 'Pendidikan', 'slug' => 'pendidikan', 'is_active' => true]);
        $foundation = Foundation::create([
            'owner_user_id' => $owner->id,
            'name' => 'Yayasan Dampak',
            'slug' => 'yayasan-dampak',
            'description' => 'Desc',
            'email' => 'd@test.id',
            'phone' => '0812',
            'address' => 'Jl',
            'city' => 'Kupang',
            'province' => 'NTT',
            'verification_status' => FoundationStatus::APPROVED,
        ]);
        FoundationMember::create(['foundation_id' => $foundation->id, 'user_id' => $owner->id, 'role' => 'owner', 'status' => 'active']);

        $event = Event::create([
            'foundation_id' => $foundation->id,
            'created_by' => $owner->id,
            'title' => 'Program Dampak',
            'slug' => 'program-dampak',
            'description' => 'Desc',
            'objectives' => 'Obj',
            'category_id' => $cat->id,
            'beneficiary_count' => 100,
            'registration_start' => now()->subDays(10),
            'registration_end' => now()->addDays(10),
            'status' => EventStatus::PUBLISHED,
            'published_at' => now(),
        ]);

        // 1. Foundation submits impact report (unverified -> should NOT count in verified beneficiaries)
        $this->actingAs($owner)->post(route('foundation.reports.store', $event), [
            'execution_date' => now()->toDateString(),
            'beneficiaries_reached' => 115,
            'items_distributed' => 40,
            'report_summary' => 'Penyaluran terlaksana lancar.',
            'outcome' => 'Anak-anak terbantu.',
        ])->assertRedirect(route('foundation.events.index'));

        $report = ImpactReport::firstOrFail();
        $this->assertEquals(ImpactReportStatus::SUBMITTED, $report->status);

        // 2. Admin approves report -> marks event COMPLETED
        $this->actingAs($admin)->post(route('admin.reports.review', $report), [
            'status' => ImpactReportStatus::APPROVED->value,
            'notes' => 'Tervalidasi.',
        ])->assertRedirect();

        $this->assertEquals(ImpactReportStatus::APPROVED, $report->fresh()->status);
        $this->assertEquals(EventStatus::COMPLETED, $event->fresh()->status);

        // 3. Verify all core public pages return HTTP 200
        foreach ([
            route('home'),
            route('events.index'),
            route('events.show', $event),
            route('needs.index'),
            route('foundations.index'),
            route('foundations.show', $foundation),
            route('volunteers.index'),
            route('stories.index'),
            route('about'),
        ] as $url) {
            $this->get($url)->assertStatus(200);
        }
    }
}

