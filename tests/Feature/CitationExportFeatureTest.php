<?php

namespace Tests\Feature;

use App\Models\Item;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CitationExportFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_ris_export_contains_required_fields(): void
    {
        $item = Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();

        $this->get('/items/' . $item->slug . '/export/ris')
            ->assertOk()
            ->assertHeader('content-type', 'application/x-research-info-systems; charset=UTF-8')
            ->assertSee('TY  - THES', false)
            ->assertSee('TI  - ' . $item->title, false)
            ->assertSee('UR  - ' . route('items.show', $item->slug), false)
            ->assertSee('ER  -', false);
    }

    public function test_bibtex_export_contains_required_fields(): void
    {
        $item = Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();

        $this->get('/items/' . $item->slug . '/export/bibtex')
            ->assertOk()
            ->assertHeader('content-type', 'application/x-bibtex; charset=UTF-8')
            ->assertSee('@phdthesis{', false)
            ->assertSee('title = {', false)
            ->assertSee('author = {', false)
            ->assertSee('year = {', false)
            ->assertSee('url = {' . route('items.show', $item->slug) . '}', false);
    }

    public function test_export_is_not_available_for_non_public_items(): void
    {
        $item = Item::query()
            ->where('status', 'draft')
            ->where('visibility', 'private')
            ->firstOrFail();

        $this->get('/items/' . $item->slug . '/export/ris')->assertNotFound();
        $this->get('/items/' . $item->slug . '/export/bibtex')->assertNotFound();
    }
}

