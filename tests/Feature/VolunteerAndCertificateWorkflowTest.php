<?php

namespace Tests\Feature;

use App\Enums\AttendanceStatus;
use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\RoleName;
use App\Enums\VolunteerApplicationStatus;
use App\Models\Event;
use App\Models\Foundation;
use App\Models\FoundationMember;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use App\Models\VolunteerApplication;
use App\Models\VolunteerCertificate;
use App\Models\VolunteerOpportunity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerAndCertificateWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_volunteer_application_selection_attendance_and_verifiable_certificate(): void
    {
        $owner = User::create(['name' => 'Foundation Owner', 'email' => 'owner@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner->assignRole(RoleName::FOUNDATION_ADMIN);

        $volunteer = User::create(['name' => 'Relawan Budi', 'email' => 'relawan@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $volunteer->assignRole(RoleName::DONOR);

        $cat = ItemCategory::create(['name' => 'Pendidikan', 'slug' => 'pendidikan', 'is_active' => true]);
        $foundation = Foundation::create([
            'owner_user_id' => $owner->id,
            'name' => 'Yayasan Pelita',
            'slug' => 'yayasan-pelita',
            'description' => 'Desc',
            'email' => 'y@pelita.org',
            'phone' => '0812',
            'address' => 'Sumba',
            'city' => 'Sumba Barat',
            'province' => 'NTT',
            'verification_status' => FoundationStatus::APPROVED,
        ]);
        FoundationMember::create(['foundation_id' => $foundation->id, 'user_id' => $owner->id, 'role' => 'owner', 'status' => 'active']);

        $event = Event::create([
            'foundation_id' => $foundation->id,
            'created_by' => $owner->id,
            'title' => 'Mengajar Sumba',
            'slug' => 'mengajar-sumba',
            'description' => 'Desc',
            'objectives' => 'Obj',
            'category_id' => $cat->id,
            'beneficiary_count' => 80,
            'registration_start' => now()->subDay(),
            'registration_end' => now()->addDays(15),
            'status' => EventStatus::PUBLISHED,
        ]);

        $opp = VolunteerOpportunity::create([
            'event_id' => $event->id,
            'title' => 'Relawan Pengajar SD',
            'category' => 'teaching',
            'description' => 'Mengajar membaca',
            'slots' => 3,
            'location' => 'Sumba Barat',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(5),
            'registration_deadline' => now()->addDays(10),
            'status' => 'open',
        ]);

        // 1. User applies
        $this->actingAs($volunteer)->post(route('volunteer.opportunities.apply', $opp), [
            'phone' => '081299001122',
            'motivation' => 'Ingin berbagi ilmu membaca dengan siswa SD.',
            'availability' => 'Penuh waktu',
            'emergency_contact' => 'Ibu - 081200001111',
        ])->assertRedirect(route('volunteer.applications.index'));

        $app = VolunteerApplication::firstOrFail();
        $this->assertEquals(VolunteerApplicationStatus::APPLIED, $app->status);

        // Certificate MUST NOT be issued before verified attendance
        $this->actingAs($owner)->post(route('foundation.volunteers.certificate', $app))
            ->assertSessionHas('error');
        $this->assertEquals(0, VolunteerCertificate::count());

        // 2. Foundation accepts application
        $this->actingAs($owner)->post(route('foundation.volunteers.review', $app), [
            'status' => VolunteerApplicationStatus::ACCEPTED->value,
        ])->assertRedirect();
        $this->assertEquals(VolunteerApplicationStatus::ACCEPTED, $app->fresh()->status);

        // 3. Foundation validates attendance (12 hours)
        $this->actingAs($owner)->post(route('foundation.volunteers.attendance', $app), [
            'attendance_status' => AttendanceStatus::VERIFIED->value,
            'hours_logged' => 12,
        ])->assertRedirect();
        $this->assertEquals(VolunteerApplicationStatus::COMPLETED, $app->fresh()->status);

        // 4. Foundation issues certificate -> publicly verifiable!
        $this->actingAs($owner)->post(route('foundation.volunteers.certificate', $app))
            ->assertRedirect();
        $cert = VolunteerCertificate::firstOrFail();

        $this->get(route('certificates.verify', $cert->certificate_number))
            ->assertStatus(200)
            ->assertSee($volunteer->name)
            ->assertSee($cert->certificate_number);
    }
}

