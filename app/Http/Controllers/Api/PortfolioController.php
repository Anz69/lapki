<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PortfolioItem;
use Illuminate\Http\JsonResponse;

class PortfolioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'portfolio' => PortfolioItem::query()
                ->where('is_published', true)
                ->latest('published_at')
                ->latest('created_at')
                ->get(),
        ]);
    }
}
