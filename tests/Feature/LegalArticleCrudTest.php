<?php

namespace Tests\Feature;

use App\Models\LegalArticle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalArticleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_can_create_and_publish_legal_article_visible_on_public_page(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post('/admin/legal-articles', [
            'title' => 'Perlindungan Hukum Konsumen Digital',
            'author_name' => 'Dr. Nurul Hidayah, S.H., M.H.',
            'legal_field' => 'Hukum Siber & Data',
            'summary' => 'Tinjauan hak konsumen dalam transaksi daring.',
            'content' => 'Uraian lengkap analisis perlindungan konsumen.',
            'reference_law' => 'UU Perlindungan Konsumen',
            'is_published' => '1',
        ])->assertRedirect('/admin/legal-articles');

        $article = LegalArticle::firstOrFail();
        $this->assertEquals('perlindungan-hukum-konsumen-digital', $article->slug);

        $this->get('/artikel-hukum/'.$article->slug)
            ->assertOk()
            ->assertSee('Perlindungan Hukum Konsumen Digital')
            ->assertSee('UU Perlindungan Konsumen');
    }
}
