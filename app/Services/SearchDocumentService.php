<?php

namespace App\Services;

use App\Models\Item;

class SearchDocumentService
{
    public function updateItem(string $itemId): void
    {
        $item = Item::query()
            ->with(['people', 'subjects'])
            ->find($itemId);

        if (! $item) {
            return;
        }

        $parts = [
            $item->title,
            $item->abstract,
            implode(' ', (array) ($item->metadata_jsonb['keywords'] ?? [])),
            $item->subjects->pluck('term')->implode(' '),
            $item->people->pluck('name')->implode(' '),
        ];

        $searchDocument = trim(preg_replace('/\s+/', ' ', implode(' ', array_filter($parts))));

        Item::query()
            ->whereKey($item->id)
            ->update(['search_document' => $searchDocument]);
    }
}

