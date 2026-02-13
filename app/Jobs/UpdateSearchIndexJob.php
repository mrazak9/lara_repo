<?php

namespace App\Jobs;

use App\Services\SearchDocumentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UpdateSearchIndexJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $itemId)
    {
    }

    public function handle(SearchDocumentService $searchDocumentService): void
    {
        $searchDocumentService->updateItem($this->itemId);
    }
}

