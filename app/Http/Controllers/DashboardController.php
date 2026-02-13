<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $myItemsCount = Item::query()
            ->where('owner_user_id', $user?->id)
            ->count();

        $submittedCount = Item::query()->where('workflow_state', 'submitted')->count();
        $inReviewCount = Item::query()->where('workflow_state', 'in_review')->count();
        $publishedCount = Item::query()->where('workflow_state', 'published')->count();

        return view('dashboard.index', [
            'myItemsCount' => $myItemsCount,
            'submittedCount' => $submittedCount,
            'inReviewCount' => $inReviewCount,
            'publishedCount' => $publishedCount,
        ]);
    }
}

