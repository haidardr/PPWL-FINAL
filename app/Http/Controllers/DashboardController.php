<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Project;
use App\Models\ProjectImage;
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
            'latestProjects' => Project::latest('id')->take(5)->get(),
        ]);
    }
}
