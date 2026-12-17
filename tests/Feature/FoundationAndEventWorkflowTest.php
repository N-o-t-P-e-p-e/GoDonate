<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\FoundationStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Foundation;
use App\Models\ItemCategory;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FoundationAndEventWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_foundation_registration_stores_private_documents_and_blocks_event_until_approved(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $owner = User::create(['name' => 'Owner Yayasan', 'email' => 'owner@yayasan.org', 'password' => bcrypt('password'), 'status' => 'active']);
        $owner->assignRole(RoleName::DONOR);

        $admin = User::create(['name' => 'Platform Admin', 'email' => 'admin@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $admin->assignRole(RoleName::PLATFORM_ADMIN);

        $category = ItemCategory::create(['name' => 'Pendidikan', 'slug' => 'pendidikan', 'is_active' => true]);

        // 1. Register Foundation with private docs
        $response = $this->actingAs($owner)->post(route('foundation.register.store'), [
            'name' => 'Yayasan Harapan Bangsa 3T',
            'description' => 'Membantu sekolah dasar di wilayah terpencil.',
            'established_year' => 2020,
            'category' => 'Pendidikan',
            'email' => 'info@harapan.org',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 1',
            'city' => 'Kupang',
            'province' => 'Nusa Tenggara Timur',
            'operational_area' => 'Alor & Timor Tengah Selatan',
            'pic_name' => 'Owner Yayasan',
            'legal_number' => 'AHU-123456',
            'doc_akta' => UploadedFile::fake()->create('akta.pdf', 100, 'application/pdf'),
            'doc_pic_id' => UploadedFile::fake()->create('ktp.pdf', 50, 'application/pdf'),
        ]);

        $response->assertRedirect(route('foundation.dashboard'));
        $foundation = Foundation::firstOrFail();
        $this->assertEquals(FoundationStatus::PENDING, $foundation->verification_status);
        $this->assertCount(2, $foundation->documents);

        // Private doc cannot be accessed by another user
        $stranger = User::create(['name' => 'Stranger', 'email' => 'stranger@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $this->actingAs($stranger)->get(route('private.foundation-document', $foundation->documents->first()))->assertStatus(403);

        // Unapproved foundation is redirected away from event creation
        $this->actingAs($owner)->get(route('foundation.events.create'))->assertRedirect(route('foundation.dashboard'));

        // 2. Admin approves foundation -> grants foundation_admin role
        $this->actingAs($admin)->post(route('admin.verifications.foundation', $foundation), [
            'status' => FoundationStatus::APPROVED->value,
            'notes' => 'Dokumen lengkap.',
        ])->assertRedirect();

        $foundation->refresh();
        $owner->refresh();
        $this->assertEquals(FoundationStatus::APPROVED, $foundation->verification_status);
        $this->assertTrue($owner->hasRole(RoleName::FOUNDATION_ADMIN));

        // 3. Approved foundation creates & submits event
        $this->actingAs($owner)->post(route('foundation.events.store'), [
            'title' => 'Buku untuk SD Alor',
            'category_id' => $category->id,
            'description' => 'Mengumpulkan buku untuk SD di Pulau Alor.',
            'objectives' => 'Meningkatkan literasi anak sekolah dasar.',
            'beneficiary_summary' => '90 siswa SD',
            'beneficiary_count' => 90,
            'registration_start' => now()->toDateString(),
            'registration_end' => now()->addDays(20)->toDateString(),
            'province' => 'Nusa Tenggara Timur',
            'regency' => 'Alor',
            'district' => 'Teluk Mutiara',
            'village' => 'Desa Adang',
            'requirements' => [
                ['item_name' => 'Buku Bacaan', 'quantity_target' => 100, 'unit' => 'pcs', 'priority' => 'urgent'],
            ],
            'submit_now' => '1',
        ])->assertRedirect(route('foundation.events.index'));

        $event = Event::firstOrFail();
        $this->assertEquals(EventStatus::SUBMITTED, $event->status);

        // Public guest and unrelated user should NOT see submitted event yet
        $this->actingAs($stranger)->get(route('events.show', $event))->assertStatus(404);
        auth()->logout();
        $this->get(route('events.show', $event))->assertStatus(404);

        // 4. Admin publishes event -> publicly visible
        $this->actingAs($admin)->post(route('admin.verifications.event', $event), [
            'status' => EventStatus::PUBLISHED->value,
            'notes' => 'Disetujui untuk dipublikasikan.',
        ])->assertRedirect();

        $this->get(route('events.show', $event->fresh()))->assertStatus(200);
    }
}
