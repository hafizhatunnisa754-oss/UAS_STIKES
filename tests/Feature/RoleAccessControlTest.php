<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/practice-sites')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $response = $this->post('/login', [
            'email' => 'admin@stikescakrawalamedika.ac.id',
            'password' => 'AdminStikes123!',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_editor_is_forbidden_403_from_user_management_and_admin_only_modules(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)
            ->get('/admin/users')
            ->assertForbidden();

        $this->actingAs($editor)
            ->post('/admin/users', [
                'name' => 'Unauthorized User',
                'email' => 'unauth@example.com',
                'role' => 'editor',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->assertForbidden();

        $this->actingAs($editor)
            ->get('/admin/study-programs')
            ->assertForbidden();

        $this->actingAs($editor)
            ->get('/admin/settings')
            ->assertForbidden();
    }

    public function test_admin_can_access_and_create_users_in_user_management(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Administrator STIKES');

        $this->actingAs($admin)
            ->post('/admin/users', [
                'name' => 'Staf Akademik Baru',
                'email' => 'staf@stikescakrawalamedika.ac.id',
                'role' => 'editor',
                'password' => 'StafBaru123!',
                'password_confirmation' => 'StafBaru123!',
            ])
            ->assertRedirect('/admin/users');

        $this->assertDatabaseHas('users', [
            'email' => 'staf@stikescakrawalamedika.ac.id',
            'role' => 'editor',
        ]);
    }
}
