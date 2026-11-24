<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'totalProjects' => Project::count(),
            'publishedProjects' => Project::published()->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'totalGalleryImages' => ProjectImage::count(),
            'trashedProjects' => Project::onlyTrashed()->count(),
            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),
            'pendingJobs' => DB::table('jobs')->count(),
            'failedJobs' => DB::table('failed_jobs')->count(),
            'cacheFeatured' => Cache::has('portfolio.featured'),
            'cacheCategories' => Cache::has('portfolio.categories'),
            'cacheTechnologies' => Cache::has('portfolio.technologies'),
            'latestProjects' => Project::latest('id')->take(5)->get(),
        ]);
    }

    public function clearCache(): RedirectResponse
    {
        Cache::forget('portfolio.featured');
        Cache::forget('portfolio.categories');
        Cache::forget('portfolio.technologies');

        return back()->with('success', 'Cache portfolio berhasil dibersihkan.');
    }
}
