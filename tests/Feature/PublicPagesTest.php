<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\LegalArticle;
use App\Models\LegalService;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_and_special_module_pages_are_accessible(): void
    {
        $news = News::create([
            'title' => 'Berita Peradilan Semu',
            'excerpt' => 'Ringkasan berita',
            'content' => 'Isi berita lengkap',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $announcement = Announcement::create([
            'title' => 'Pengumuman PMB',
            'content' => 'Isi pengumuman',
            'priority' => 'penting',
            'is_published' => true,
            'published_at' => now(),
        ]);

        StudyProgram::create([
            'name' => 'Ilmu Hukum',
            'degree' => 'S1',
            'accreditation' => 'Unggul',
            'description' => 'Deskripsi prodi',
        ]);

        Facility::create([
            'name' => 'Moot Court',
            'category' => 'Laboratorium',
            'description' => 'Ruang sidang semu',
        ]);

        $service = LegalService::create([
            'title' => 'Konsultasi Hukum Gratis',
            'category' => 'konsultasi',
            'summary' => 'Ringkasan layanan',
            'description' => 'Deskripsi layanan',
            'requirements' => 'Fotokopi KTP',
            'schedule' => 'Senin-Jumat',
            'contact_info' => 'lbh@stih-nusantara.ac.id',
            'is_active' => true,
        ]);

        $article = LegalArticle::create([
            'title' => 'Analisis UU PDP',
            'author_name' => 'Dr. Hendra Wijaya',
            'legal_field' => 'Hukum Siber & Data',
            'summary' => 'Ringkasan artikel',
            'content' => 'Isi kajian hukum',
            'reference_law' => 'UU No. 27 Tahun 2022',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get('/')->assertOk()->assertSee('STIH Nusantara');
        $this->get('/profil')->assertOk();
        $this->get('/program-studi')->assertOk()->assertSee('Ilmu Hukum');
        $this->get('/fasilitas')->assertOk()->assertSee('Moot Court');
        $this->get('/berita')->assertOk()->assertSee($news->title);
        $this->get('/berita/'.$news->slug)->assertOk()->assertSee($news->title);
        $this->get('/pengumuman')->assertOk()->assertSee($announcement->title);
        $this->get('/pengumuman/'.$announcement->slug)->assertOk();
        $this->get('/layanan-bantuan-hukum')->assertOk()->assertSee($service->title);
        $this->get('/layanan-bantuan-hukum/'.$service->slug)->assertOk()->assertSee('Fotokopi KTP');
        $this->get('/artikel-hukum')->assertOk()->assertSee($article->title);
        $this->get('/artikel-hukum/'.$article->slug)->assertOk()->assertSee('UU No. 27 Tahun 2022');
        $this->get('/layanan-bantuan-hukum/slug-tidak-ada')->assertNotFound();
    }
}
