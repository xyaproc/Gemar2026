<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Set up standard roles
        $roles = ['Super Admin', 'Content Admin', 'Event Admin', 'Donation Admin'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_super_admin_can_access_all_dashboard_menus(): void
    {
        $superAdmin = User::factory()->create();
        $superAdmin->assignRole('Super Admin');

        $this->actingAs($superAdmin);

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);

        $response = $this->get('/admin/programs');
        $response->assertStatus(200);

        $response = $this->get('/admin/users');
        $response->assertStatus(200);

        $response = $this->get('/admin/settings');
        $response->assertStatus(200);

        $response = $this->get('/admin/team-members');
        $response->assertStatus(200);
    }

    public function test_donation_admin_is_restricted_from_other_menus(): void
    {
        $donationAdmin = User::factory()->create();
        $donationAdmin->assignRole('Donation Admin');

        $this->actingAs($donationAdmin);

        // Can access dashboard & donations
        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);

        $response = $this->get('/admin/donations');
        $response->assertStatus(200);

        // Cannot access programs
        $response = $this->get('/admin/programs');
        $response->assertStatus(403);

        // Cannot access users
        $response = $this->get('/admin/users');
        $response->assertStatus(403);

        // Cannot access team members
        $response = $this->get('/admin/team-members');
        $response->assertStatus(403);
    }
}
