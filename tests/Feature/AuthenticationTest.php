<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials_and_logout(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'admin@test.ac.id',
            'password' => Hash::make('Secret#123'),
        ]);

        $this->post('/login', [
            'email' => 'admin@test.ac.id',
            'password' => 'Secret#123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@test.ac.id',
            'password' => Hash::make('Secret#123'),
        ]);

        $this->post('/login', [
            'email' => 'admin@test.ac.id',
            'password' => 'SalahPassword',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
