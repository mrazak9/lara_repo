<?php

namespace App\Http\Controllers;

use App\Services\OaiPmh\OaiService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OaiController extends Controller
{
    public function __construct(private readonly OaiService $oaiService)
    {
    }

    public function index(Request $request): Response
    {
        $result = $this->oaiService->handle($request);

        return response($result['xml'], $result['status'], [
            'Content-Type' => 'text/xml; charset=UTF-8',
        ]);
    }
}

