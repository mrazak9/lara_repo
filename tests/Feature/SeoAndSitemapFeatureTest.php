<?php

namespace Tests\Feature;

use App\Models\Item;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoAndSitemapFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_item_detail_contains_citation_meta_and_json_ld(): void
    {
        $item = Item::query()
            ->with(['people', 'files'])
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();

        $response = $this->get('/items/' . $item->slug)
            ->assertOk()
            ->assertSee('name="citation_title"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee('"@type":"ScholarlyArticle"', false)
            ->assertSee('rel="canonical"', false);

        $hasOpenFile = $item->files->contains(fn ($file) => $file->access === 'open');
        if ($hasOpenFile) {
            $response->assertSee('name="citation_pdf_url"', false);
        }
    }

    public function test_sitemap_index_and_items_are_accessible(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8')
            ->assertSee('<sitemapindex', false)
            ->assertSee('/sitemaps/items-1.xml', false);

        $this->get('/sitemaps/items-1.xml')
            ->assertOk()
            ->assertHeader('content-type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/items/', false);
    }
}

