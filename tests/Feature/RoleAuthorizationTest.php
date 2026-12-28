<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_is_forbidden_403_from_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/users')->assertForbidden();
        $this->actingAs($editor)->get('/admin/users/create')->assertForbidden();
        $this->actingAs($editor)->post('/admin/users', [
            'name' => 'Akun Baru',
            'email' => 'baru@test.ac.id',
            'role' => 'editor',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertForbidden();
    }

    public function test_editor_is_forbidden_from_study_programs_and_facilities_but_allowed_on_content(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/study-programs')->assertForbidden();
        $this->actingAs($editor)->get('/admin/facilities')->assertForbidden();

        $this->actingAs($editor)->get('/admin/dashboard')->assertOk();
        $this->actingAs($editor)->get('/admin/news')->assertOk();
        $this->actingAs($editor)->get('/admin/announcements')->assertOk();
        $this->actingAs($editor)->get('/admin/legal-services')->assertOk();
        $this->actingAs($editor)->get('/admin/legal-articles')->assertOk();
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/study-programs')->assertOk();
        $this->actingAs($admin)->get('/admin/facilities')->assertOk();
    }
}
