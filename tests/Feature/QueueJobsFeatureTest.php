<?php

namespace Tests\Feature;

use App\Jobs\RegenerateSitemapsJob;
use App\Jobs\UpdateSearchIndexJob;
use App\Models\Item;
use App\Models\Unit;
use App\Services\SearchDocumentService;
use App\Services\SitemapService;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class QueueJobsFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_saved_dispatches_index_and_sitemap_jobs(): void
    {
        Queue::fake();

        $unit = Unit::query()->create([
            'id' => (string) Str::uuid(),
            'name' => 'Teknik Informatika',
            'slug' => 'ti',
        ]);

        Item::query()->create([
            'id' => (string) Str::uuid(),
            'slug' => 'item-antrian-1',
            'title' => 'Item Antrian 1',
            'abstract' => 'Abstrak item antrian',
            'issued_at' => now()->subDay(),
            'language' => 'id',
            'metadata_jsonb' => ['keywords' => ['queue', 'search']],
            'unit_id' => $unit->id,
            'status' => 'published',
            'visibility' => 'public',
        ]);

        Queue::assertPushed(UpdateSearchIndexJob::class);
        Queue::assertPushed(RegenerateSitemapsJob::class);
    }

    public function test_update_search_index_job_updates_search_document_column(): void
    {
        $this->seed(RepositoryCoreSeeder::class);

        $item = Item::query()->where('status', 'published')->firstOrFail();
        Item::query()->whereKey($item->id)->update(['search_document' => null]);

        $job = new UpdateSearchIndexJob($item->id);
        $job->handle(app(SearchDocumentService::class));

        $item->refresh();
        $this->assertNotNull($item->search_document);
        $this->assertStringContainsString($item->title, $item->search_document);
    }

    public function test_regenerate_sitemaps_job_warms_sitemap_cache(): void
    {
        $this->seed(RepositoryCoreSeeder::class);

        $service = app(SitemapService::class);
        $job = new RegenerateSitemapsJob();
        $job->handle($service);

        $this->assertNotNull(cache()->get($service->indexKey()));
        $this->assertNotNull(cache()->get($service->itemsKey(1)));
    }
}

