<?php

namespace App\Http\Controllers;

use App\Services\SitemapService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(private readonly SitemapService $sitemapService)
    {
    }

    public function index(): Response
    {
        $xml = $this->sitemapService->getIndexXml();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function items(int $page): Response
    {
        $xml = $this->sitemapService->getItemsXml($page);
        if ($xml === null) {
            abort(404);
        }

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
