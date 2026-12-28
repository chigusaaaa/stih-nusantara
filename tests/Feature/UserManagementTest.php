<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_delete_other_users_but_not_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Editor Baru',
            'email' => 'editor.baru@stih-nusantara.ac.id',
            'role' => 'editor',
            'password' => 'EditorPass#2026',
            'password_confirmation' => 'EditorPass#2026',
        ])->assertRedirect('/admin/users');

        $created = User::where('email', 'editor.baru@stih-nusantara.ac.id')->firstOrFail();
        $this->assertEquals('editor', $created->role);

        $this->actingAs($admin)->delete('/admin/users/'.$admin->id)->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->delete('/admin/users/'.$created->id)->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }
}
