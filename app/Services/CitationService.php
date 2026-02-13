<?php

namespace App\Services;

use App\Models\Item;

class CitationService
{
    public function toRis(Item $item): string
    {
        $authors = $item->people
            ->where('pivot.role', 'author')
            ->sortBy('pivot.order')
            ->pluck('name')
            ->values();

        $lines = [
            'TY  - THES',
            'TI  - ' . $item->title,
        ];

        foreach ($authors as $author) {
            $lines[] = 'AU  - ' . $author;
        }

        if ($item->issued_at) {
            $lines[] = 'PY  - ' . $item->issued_at->format('Y');
        }

        if (! empty($item->abstract)) {
            $lines[] = 'AB  - ' . trim((string) $item->abstract);
        }

        $lines[] = 'UR  - ' . route('items.show', $item->slug);
        $lines[] = 'ER  -';

        return implode("\r\n", $lines) . "\r\n";
    }

    public function toBibtex(Item $item): string
    {
        $authors = $item->people
            ->where('pivot.role', 'author')
            ->sortBy('pivot.order')
            ->pluck('name')
            ->values()
            ->implode(' and ');

        $year = $item->issued_at?->format('Y') ?? now()->format('Y');
        $bibKey = $this->makeBibKey($item, $year);

        $fields = [
            "title = {" . $this->escapeBraces($item->title) . '}',
            "author = {" . $this->escapeBraces($authors) . '}',
            "year = {" . $year . '}',
            "url = {" . route('items.show', $item->slug) . '}',
        ];

        if (! empty($item->abstract)) {
            $fields[] = "abstract = {" . $this->escapeBraces((string) $item->abstract) . '}';
        }

        return "@phdthesis{" . $bibKey . ",\n  "
            . implode(",\n  ", $fields)
            . "\n}\n";
    }

    private function makeBibKey(Item $item, string $year): string
    {
        $slug = preg_replace('/[^a-z0-9]+/i', '', $item->slug) ?: 'item';

        return strtolower($slug . $year);
    }

    private function escapeBraces(string $value): string
    {
        return str_replace(['{', '}'], ['\\{', '\\}'], $value);
    }
}

