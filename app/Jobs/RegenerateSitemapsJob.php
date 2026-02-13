<?php

namespace App\Jobs;

use App\Services\SitemapService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RegenerateSitemapsJob implements ShouldQueue
{
    use Queueable;

    public function handle(SitemapService $sitemapService): void
    {
        $sitemapService->warmCache();
    }
}

