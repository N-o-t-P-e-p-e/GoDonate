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

    public function test_guest_who_starts_a_donation_returns_to_the_form_after_registering(): void
    {
        $this->get(route('donor.donations.create'))->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk untuk mulai berdonasi');

        $this->post('/register', [
            'name' => 'Calon Donatur',
            'email' => 'calon@godonate.id',
            'primary_intent' => 'donor',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('donor.donations.create'));

        $this->assertAuthenticated();
    }

    public function test_authenticated_donor_sees_the_donation_form(): void
    {
        $donor = User::create([
            'name' => "Dewi O'Hara",
            'email' => 'dewi@test.id',
            'password' => bcrypt('password'),
            'status' => 'active',
        ]);
        $donor->assignRole(RoleName::DONOR);

        $this->actingAs($donor)
            ->get(route('donor.donations.create'))
            ->assertOk()
            ->assertSee('Barang apa yang ingin Anda donasikan?')
            ->assertSee('Tinjau &amp; kirim', false);
    }

    public function test_registration_without_pending_destination_uses_intent_default(): void
    {
        $this->post('/register', [
            'name' => 'Calon Volunteer',
            'email' => 'volunteer-baru@godonate.id',
            'primary_intent' => 'volunteer',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('volunteer.dashboard'));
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

    public function test_shipping_details_only_accepted_between_approval_and_hub_arrival(): void
    {
        $donor = User::create(['name' => 'Donor Resi', 'email' => 'resi@test.id', 'password' => bcrypt('password'), 'status' => 'active']);
        $tracking = ['courier_name' => 'JNE', 'tracking_number' => 'JNE123'];

        $makeDonation = fn (string $code, DonationSubmissionStatus $submission, ShippingStatus $shipping) => Donation::create([
            'reference_code' => $code,
            'donor_id' => $donor->id,
            'shipping_method' => ShippingMethod::SHIP_TO_HUB,
            'shipping_status' => $shipping,
            'submission_status' => $submission,
        ]);

        $pending = $makeDonation('GD-TEST-P', DonationSubmissionStatus::PENDING_REVIEW, ShippingStatus::NOT_SHIPPED);
        $this->actingAs($donor)->post(route('donor.donations.tracking', $pending), $tracking)->assertStatus(403);
        $this->actingAs($donor)->get(route('donor.donations.show', $pending))->assertDontSee('Nomor resi');

        $inspected = $makeDonation('GD-TEST-I', DonationSubmissionStatus::APPROVED, ShippingStatus::INSPECTED);
        $this->actingAs($donor)->post(route('donor.donations.tracking', $inspected), $tracking)->assertStatus(403);
        $this->assertSame(ShippingStatus::INSPECTED, $inspected->fresh()->shipping_status);

        $approved = $makeDonation('GD-TEST-A', DonationSubmissionStatus::APPROVED, ShippingStatus::NOT_SHIPPED);
        $this->actingAs($donor)->get(route('donor.donations.show', $approved))->assertSee('Nomor resi');
        $this->actingAs($donor)->post(route('donor.donations.tracking', $approved), $tracking)->assertRedirect();
        $this->assertSame(ShippingStatus::IN_TRANSIT, $approved->fresh()->shipping_status);
    }
}

