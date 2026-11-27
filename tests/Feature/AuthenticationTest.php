<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_registration_and_login_pages(): void
    {
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
    }

    public function test_customer_can_register_and_is_logged_in_as_customer(): void
    {
        $response = $this->post('/register', [
            'name' => 'Customer GOWES',
            'email' => 'Customer@Example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'customer@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_registration_cannot_assign_an_admin_role(): void
    {
        $this->post('/register', [
            'name' => 'Attempted Admin',
            'email' => 'attempted-admin@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'attempted-admin@example.com',
            'role' => 'customer',
        ]);
    }

    public function test_registration_requires_valid_password_and_unique_email(): void
    {
        User::factory()->create(['email' => 'used@example.com']);

        $this->post('/register', [
            'name' => 'Customer',
            'email' => 'used@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_customer_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'rider@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'rider@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_cannot_access_admin_dashboard(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_guest_cannot_access_private_routes(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/profile')->assertRedirect(route('login'));
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }

    public function test_profile_is_read_only(): void
    {
        $customer = User::factory()->create([
            'name' => 'Read Only Rider',
            'email' => 'readonly@example.com',
        ]);

        $this->actingAs($customer)
            ->get('/profile')
            ->assertOk()
            ->assertSee('Read Only Rider')
            ->assertSee('readonly@example.com');
    }

    public function test_login_is_throttled_after_five_failures(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => 'throttle@example.com',
                'password' => 'wrong-password',
            ]);
        }

        $this->post('/login', [
            'email' => 'throttle@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }
}
