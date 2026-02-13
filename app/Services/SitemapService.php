<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Facades\Cache;

class SitemapService
{
    private const PAGE_SIZE = 500;
    private const CACHE_TTL_MINUTES = 60;

    public function getIndexXml(): string
    {
        return Cache::remember(
            $this->indexKey(),
            now()->addMinutes(self::CACHE_TTL_MINUTES),
            fn () => $this->renderIndexXml()
        );
    }

    public function getItemsXml(int $page): ?string
    {
        if ($page < 1) {
            return null;
        }

        $key = $this->itemsKey($page);

        return Cache::remember($key, now()->addMinutes(self::CACHE_TTL_MINUTES), function () use ($page) {
            $items = Item::query()
                ->where('status', 'published')
                ->where('visibility', 'public')
                ->orderBy('id')
                ->forPage($page, self::PAGE_SIZE)
                ->get();

            if ($items->isEmpty()) {
                return null;
            }

            return view('sitemaps.items', ['items' => $items])->render();
        });
    }

    public function warmCache(): void
    {
        $oldPages = (int) Cache::get($this->pagesCountKey(), 0);
        $newPages = $this->totalPages();

        foreach (range(1, max($oldPages, $newPages, 1)) as $page) {
            Cache::forget($this->itemsKey($page));
        }
        Cache::forget($this->indexKey());

        Cache::put($this->pagesCountKey(), $newPages, now()->addMinutes(self::CACHE_TTL_MINUTES));
        $this->getIndexXml();
        foreach (range(1, $newPages) as $page) {
            $this->getItemsXml($page);
        }
    }

    public function indexKey(): string
    {
        return 'sitemap:index';
    }

    public function itemsKey(int $page): string
    {
        return 'sitemap:items:' . $page;
    }

    private function pagesCountKey(): string
    {
        return 'sitemap:pages_count';
    }

    private function totalPages(): int
    {
        $total = Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->count();

        return max(1, (int) ceil($total / self::PAGE_SIZE));
    }

    private function renderIndexXml(): string
    {
        return view('sitemaps.index', [
            'pages' => range(1, $this->totalPages()),
        ])->render();
    }
}

