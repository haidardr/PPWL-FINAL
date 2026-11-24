<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () => Project::with('category')
            ->published()
            ->where('is_featured', true)
            ->latest('id')
            ->take(6)
            ->get());

        return view('home', compact('featured'));
    }
}
