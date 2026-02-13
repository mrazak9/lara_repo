<?php

namespace Tests\Feature;

use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_search_page_loads(): void
    {
        $this->get('/search')
            ->assertOk()
            ->assertSee('Search Repository')
            ->assertSee('Search Result');
    }

    public function test_search_query_returns_matching_items(): void
    {
        $this->get('/search?q=Karya+Ilmiah+1')
            ->assertOk()
            ->assertSee('Karya Ilmiah 1');
    }

    public function test_search_filter_by_year_and_unit(): void
    {
        $this->get('/search?year=' . now()->subDays(1)->year . '&unit=teknik-informatika')
            ->assertOk();
    }
}

