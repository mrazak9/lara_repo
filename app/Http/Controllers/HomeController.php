<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $items = Item::query()
            ->with(['unit', 'people', 'subjects'])
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->orderByDesc('issued_at')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('home.index', [
            'items' => $items,
        ]);
    }
}
