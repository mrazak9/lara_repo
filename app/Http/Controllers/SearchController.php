<?php

namespace App\Http\Controllers;

use App\Services\SearchService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __construct(private readonly SearchService $searchService)
    {
    }

    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->query('q', ''),
            'year' => $request->query('year'),
            'unit' => $request->query('unit'),
            'subject' => $request->query('subject'),
            'author' => $request->query('author'),
        ];

        $result = $this->searchService->search($filters);

        return view('search.index', [
            'items' => $result['items'],
            'facets' => $result['facets'],
            'filters' => $filters,
        ]);
    }
}

