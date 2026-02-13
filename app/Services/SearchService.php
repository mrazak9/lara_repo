<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Person;
use App\Models\Subject;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class SearchService
{
    public function search(array $filters): array
    {
        $q = trim((string) ($filters['q'] ?? ''));
        $year = $filters['year'] ?? null;
        $unit = $filters['unit'] ?? null;
        $subject = $filters['subject'] ?? null;
        $author = $filters['author'] ?? null;

        $itemsQuery = Item::query()
            ->select('items.*')
            ->with(['unit', 'people', 'subjects'])
            ->where('status', 'published')
            ->where('visibility', 'public');

        $this->applyTextSearch($itemsQuery, $q);

        if ($year) {
            $itemsQuery->whereYear('issued_at', (int) $year);
        }

        if ($unit) {
            $itemsQuery->whereHas('unit', fn (Builder $query) => $query->where('slug', $unit));
        }

        if ($subject) {
            $itemsQuery->whereHas('subjects', fn (Builder $query) => $query->where('subjects.slug', $subject));
        }

        if ($author) {
            $itemsQuery->whereHas('people', function (Builder $query) use ($author) {
                $query
                    ->where('people.slug', $author)
                    ->where('item_people.role', 'author');
            });
        }

        if ($q !== '') {
            $itemsQuery
                ->selectRaw(
                    "ts_rank_cd(to_tsvector('simple', {$this->searchSourceExpression()}), websearch_to_tsquery('simple', ?)) AS search_rank",
                    [$q]
                )
                ->selectRaw('similarity(title, ?) AS title_similarity', [$q])
                ->orderByDesc('search_rank')
                ->orderByDesc('title_similarity');
        }

        $itemsQuery->orderByDesc('issued_at')->orderByDesc('created_at');

        $items = $itemsQuery->paginate(10)->withQueryString();

        return [
            'items' => $items,
            'facets' => [
                'years' => $this->facetYears($q),
                'units' => $this->facetUnits($q),
                'subjects' => $this->facetSubjects($q),
                'authors' => $this->facetAuthors($q),
            ],
        ];
    }

    private function applyTextSearch(Builder $query, string $q): void
    {
        if ($q === '') {
            return;
        }

        $query->where(function (Builder $inner) use ($q) {
            $inner
                ->whereRaw(
                    "to_tsvector('simple', {$this->searchSourceExpression()}) @@ websearch_to_tsquery('simple', ?)",
                    [$q]
                )
                ->orWhereRaw('similarity(title, ?) > 0.2', [$q])
                ->orWhereRaw('similarity(abstract, ?) > 0.2', [$q]);
        });
    }

    private function baseFacetQuery(string $q): Builder
    {
        $query = Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public');

        $this->applyTextSearch($query, $q);

        return $query;
    }

    private function facetYears(string $q): Collection
    {
        return $this->baseFacetQuery($q)
            ->selectRaw('EXTRACT(YEAR FROM issued_at) AS year_key, COUNT(*) AS total')
            ->whereNotNull('issued_at')
            ->groupBy('year_key')
            ->orderByDesc('year_key')
            ->get();
    }

    private function facetUnits(string $q): Collection
    {
        return Unit::query()
            ->select('units.slug', 'units.name')
            ->selectRaw('COUNT(items.id) AS total')
            ->join('items', 'items.unit_id', '=', 'units.id')
            ->where('items.status', 'published')
            ->where('items.visibility', 'public')
            ->when($q !== '', function ($query) use ($q) {
                $query->whereRaw(
                    "to_tsvector('simple', {$this->searchSourceExpression('items')}) @@ websearch_to_tsquery('simple', ?)",
                    [$q]
                );
            })
            ->groupBy('units.slug', 'units.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
    }

    private function facetSubjects(string $q): Collection
    {
        return Subject::query()
            ->select('subjects.slug', 'subjects.term')
            ->selectRaw('COUNT(items.id) AS total')
            ->join('item_subjects', 'item_subjects.subject_id', '=', 'subjects.id')
            ->join('items', 'items.id', '=', 'item_subjects.item_id')
            ->where('items.status', 'published')
            ->where('items.visibility', 'public')
            ->when($q !== '', function ($query) use ($q) {
                $query->whereRaw(
                    "to_tsvector('simple', {$this->searchSourceExpression('items')}) @@ websearch_to_tsquery('simple', ?)",
                    [$q]
                );
            })
            ->groupBy('subjects.slug', 'subjects.term')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
    }

    private function facetAuthors(string $q): Collection
    {
        return Person::query()
            ->select('people.slug', 'people.name')
            ->selectRaw('COUNT(items.id) AS total')
            ->join('item_people', function ($join) {
                $join
                    ->on('item_people.person_id', '=', 'people.id')
                    ->where('item_people.role', '=', 'author');
            })
            ->join('items', 'items.id', '=', 'item_people.item_id')
            ->where('items.status', 'published')
            ->where('items.visibility', 'public')
            ->when($q !== '', function ($query) use ($q) {
                $query->whereRaw(
                    "to_tsvector('simple', {$this->searchSourceExpression('items')}) @@ websearch_to_tsquery('simple', ?)",
                    [$q]
                );
            })
            ->groupBy('people.slug', 'people.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get();
    }

    private function searchSourceExpression(string $table = ''): string
    {
        $prefix = $table !== '' ? $table . '.' : '';

        return "coalesce({$prefix}search_document, coalesce({$prefix}title,'') || ' ' || coalesce({$prefix}abstract,'') || ' ' || coalesce({$prefix}metadata_jsonb->>'keywords',''))";
    }
}
