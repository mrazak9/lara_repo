<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Item;
use App\Services\CitationService;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ItemController extends Controller
{
    public function __construct(private readonly CitationService $citationService)
    {
    }

    public function show(string $slug): Response|View
    {
        $item = Item::query()
            ->with(['unit', 'people', 'subjects', 'files'])
            ->where('slug', $slug)
            ->firstOrFail();

        if ($item->workflow_state?->value === 'withdrawn') {
            return response()->view('items.withdrawn', [
                'item' => $item,
            ], 410);
        }

        if ($item->status !== 'published' || $item->visibility !== 'public') {
            abort(404);
        }

        return view('items.show', [
            'item' => $item,
        ]);
    }

    public function download(string $slug, string $fileId): Response|View|BinaryFileResponse
    {
        $item = Item::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();

        $file = File::query()
            ->where('id', $fileId)
            ->where('item_id', $item->id)
            ->firstOrFail();

        if ($file->access === 'embargo' && $file->embargo_until && Carbon::now()->lt($file->embargo_until)) {
            return response()->view('items.embargo', [
                'item' => $item,
                'file' => $file,
            ], 423);
        }

        if (!Storage::disk('local')->exists($file->path)) {
            abort(404, 'File tidak ditemukan di storage lokal.');
        }

        return response()->download(
            Storage::disk('local')->path($file->path),
            basename($file->path),
            ['Content-Type' => $file->mime ?: 'application/octet-stream']
        );
    }

    public function exportRis(string $slug): Response
    {
        $item = $this->publishedPublicItem($slug);
        $payload = $this->citationService->toRis($item);

        return response($payload, 200, [
            'Content-Type' => 'application/x-research-info-systems; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $item->slug . '.ris"',
        ]);
    }

    public function exportBibtex(string $slug): Response
    {
        $item = $this->publishedPublicItem($slug);
        $payload = $this->citationService->toBibtex($item);

        return response($payload, 200, [
            'Content-Type' => 'application/x-bibtex; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $item->slug . '.bib"',
        ]);
    }

    private function publishedPublicItem(string $slug): Item
    {
        return Item::query()
            ->with(['people', 'subjects', 'files', 'unit'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();
    }
}
