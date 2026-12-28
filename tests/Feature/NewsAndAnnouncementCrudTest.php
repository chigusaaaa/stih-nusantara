<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsAndAnnouncementCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_news_crud_and_public_pagination(): void
    {
        $admin = User::factory()->admin()->create();

        for ($i = 1; $i <= 8; $i++) {
            News::create([
                'title' => "Berita Kampus Ke-{$i}",
                'excerpt' => "Ringkasan berita {$i}",
                'content' => "Konten lengkap berita {$i}",
                'is_published' => true,
                'published_at' => now()->subMinutes($i),
                'user_id' => $admin->id,
            ]);
        }

        $this->get('/berita')->assertOk()->assertSee('Berita Kampus Ke-1');
        $this->get('/berita?page=2')->assertOk()->assertSee('Berita Kampus Ke-8');

        $this->actingAs($admin)->post('/admin/announcements', [
            'title' => 'Pengumuman Ujian Akhir',
            'priority' => 'penting',
            'content' => 'Pelaksanaan UAS dimulai Senin depan.',
            'is_published' => '1',
        ])->assertRedirect('/admin/announcements');

        $this->assertDatabaseHas('announcements', [
            'title' => 'Pengumuman Ujian Akhir',
            'priority' => 'penting',
        ]);
    }
}
