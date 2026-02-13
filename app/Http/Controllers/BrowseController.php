<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Person;
use App\Models\Subject;
use App\Models\Unit;
use Illuminate\View\View;

class BrowseController extends Controller
{
    public function byYear(int $year): View
    {
        $items = Item::query()
            ->with(['unit', 'people', 'subjects'])
            ->whereYear('issued_at', $year)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->orderByDesc('issued_at')
            ->paginate(10)
            ->withQueryString();

        return view('browse.index', [
            'title' => 'Browse by Year: ' . $year,
            'items' => $items,
        ]);
    }

    public function byUnit(string $slug): View
    {
        $unit = Unit::query()->where('slug', $slug)->firstOrFail();

        $items = Item::query()
            ->with(['unit', 'people', 'subjects'])
            ->where('unit_id', $unit->id)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->orderByDesc('issued_at')
            ->paginate(10)
            ->withQueryString();

        return view('browse.index', [
            'title' => 'Browse by Unit: ' . $unit->name,
            'items' => $items,
        ]);
    }

    public function bySubject(string $slug): View
    {
        $subject = Subject::query()->where('slug', $slug)->firstOrFail();

        $items = Item::query()
            ->with(['unit', 'people', 'subjects'])
            ->whereHas('subjects', fn ($query) => $query->where('subjects.id', $subject->id))
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->orderByDesc('issued_at')
            ->paginate(10)
            ->withQueryString();

        return view('browse.index', [
            'title' => 'Browse by Subject: ' . $subject->term,
            'items' => $items,
        ]);
    }

    public function byAuthor(string $slug): View
    {
        $author = Person::query()->where('slug', $slug)->firstOrFail();

        $items = Item::query()
            ->with(['unit', 'people', 'subjects'])
            ->whereHas('people', fn ($query) => $query->where('people.id', $author->id)->where('item_people.role', 'author'))
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->orderByDesc('issued_at')
            ->paginate(10)
            ->withQueryString();

        return view('browse.index', [
            'title' => 'Browse by Author: ' . $author->name,
            'items' => $items,
        ]);
    }
}
