<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessAndAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'user@example.test',
            'password' => bcrypt('password'),
            'role' => 'User',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_open_admin_data_management(): void
    {
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'regular@example.test',
            'password' => bcrypt('password'),
            'role' => 'User',
        ]);

        $this->actingAs($user)->get('/manage/couples')->assertForbidden();
    }

    public function test_admin_can_open_data_management(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('password'),
            'role' => 'Admin',
        ]);

        $this->actingAs($admin)->get('/manage/couples')->assertOk();
    }
}
