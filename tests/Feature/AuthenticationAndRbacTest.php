<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Donation;
use App\Models\Role;
use App\Models\User;
use App\Enums\ShippingMethod;
use App\Enums\ShippingStatus;
use App\Enums\DonationSubmissionStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach (RoleName::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }
    }

    public function test_user_can_register_and_login_and_logout(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test Donatur',
            'email' => 'testdonor@godonate.id',
            'phone' => '081234567890',
            'primary_intent' => 'donor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('donor.dashboard'));
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'testdonor@godonate.id',
            'password' => 'password123',
        ])->assertRedirect(route('donor.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_donor_cannot_access_admin_or_warehouse_routes(): void
    {
        $donor = User::create([
            'name' => 'Donor Biasa',
            'email' => 'donor@test.id',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);
        $donor->assignRole(RoleName::DONOR);

        $this->actingAs($donor)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($donor)->get(route('warehouse.dashboard'))->assertStatus(403);
    }

    public function test_donor_cannot_view_another_donors_donation(): void
    {
        $donorA = User::create(['name' => 'Donor A', 'email' => 'a@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $donorB = User::create(['name' => 'Donor B', 'email' => 'b@test.id', 'password' => bcrypt('password'), 'status' => 'active']);

        $donation = Donation::create([
            'reference_code' => 'GD-TEST-0001',
            'donor_id' => $donorA->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => ShippingStatus::NOT_SHIPPED,
            'submission_status' => DonationSubmissionStatus::PENDING_REVIEW,
        ]);

        $this->actingAs($donorB)->get(route('donor.donations.show', $donation))->assertStatus(403);
        $this->actingAs($donorA)->get(route('donor.donations.show', $donation))->assertStatus(200);
    }
}

