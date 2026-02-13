<?php

namespace App\Observers;

use App\Jobs\RegenerateSitemapsJob;
use App\Jobs\UpdateSearchIndexJob;
use App\Models\Item;

class ItemObserver
{
    public function saved(Item $item): void
    {
        UpdateSearchIndexJob::dispatch($item->id);

        if ($item->wasRecentlyCreated || $item->wasChanged(['status', 'visibility', 'slug', 'issued_at', 'updated_at'])) {
            RegenerateSitemapsJob::dispatch();
        }
    }

    public function deleted(Item $item): void
    {
        RegenerateSitemapsJob::dispatch();
    }
}

