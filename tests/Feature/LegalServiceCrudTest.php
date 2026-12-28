<?php

namespace Tests\Feature;

use App\Models\LegalService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalServiceCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_create_update_and_delete_legal_service_with_unique_slug(): void
    {
        $editor = User::factory()->editor()->create();

        $payload = [
            'title' => 'Bantuan Hukum Ketenagakerjaan',
            'category' => 'konsultasi',
            'summary' => 'Konsultasi perselisihan hubungan industrial.',
            'description' => 'Pendampingan pekerja dan konsultasi hak normatif.',
            'requirements' => 'KTP dan surat perjanjian kerja.',
            'schedule' => 'Senin - Jumat, 09.00 - 15.00',
            'contact_info' => 'lbh@stih-nusantara.ac.id',
            'is_active' => '1',
        ];

        $this->actingAs($editor)->post('/admin/legal-services', $payload)->assertRedirect('/admin/legal-services');
        $this->actingAs($editor)->post('/admin/legal-services', $payload)->assertRedirect('/admin/legal-services');

        $services = LegalService::orderBy('id')->get();
        $this->assertCount(2, $services);
        $this->assertEquals('bantuan-hukum-ketenagakerjaan', $services[0]->slug);
        $this->assertEquals('bantuan-hukum-ketenagakerjaan-2', $services[1]->slug);

        $this->actingAs($editor)->put('/admin/legal-services/'.$services[0]->id, [
            ...$payload,
            'title' => 'Bantuan Hukum Industrial',
            'category' => 'non-litigasi',
        ])->assertRedirect('/admin/legal-services');

        $this->assertDatabaseHas('legal_services', [
            'id' => $services[0]->id,
            'title' => 'Bantuan Hukum Industrial',
            'category' => 'non-litigasi',
        ]);

        $this->actingAs($editor)->delete('/admin/legal-services/'.$services[1]->id)->assertRedirect('/admin/legal-services');
        $this->assertDatabaseMissing('legal_services', ['id' => $services[1]->id]);
    }

    public function test_legal_service_validation_rejects_empty_required_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/legal-services', ['title' => '', 'category' => 'invalid'])
            ->assertSessionHasErrors(['title', 'category', 'summary', 'description', 'requirements', 'schedule', 'contact_info']);
    }
}
