<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $selectedAuthor = $request->input('author');
        $selectedStatus = $request->input('status');
        $selectedCategory = $request->input('category');
        $selectedTechnology = $request->input('technology');
        $search = $request->input('search');
        $sort = $request->query('sort', 'terbaru');
        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [5, 10, 25], true)) {
            $perPage = 10;
        }

        $isAdmin = $request->user()?->role === 'admin';

        $query = Project::with(['category', 'technologies'])
            ->when(! $isAdmin, fn ($q) => $q->published())
            ->when($selectedAuthor, fn ($q, $a) => $q->where('author', $a))
            ->when($isAdmin && $selectedStatus, fn ($q, $s) => $q->where('status', $s))
            ->when($selectedCategory, fn ($q, $c) => $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->when($selectedTechnology, fn ($q, $t) => $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)))
            ->when($search, fn ($q, $s) => $q->search($s));

        $stats = [
            'total' => (clone $query)->count(),
            'total_price' => (clone $query)->sum('price'),
            'max_price' => (clone $query)->max('price') ?? 0,
            'min_price' => (clone $query)->min('price') ?? 0,
        ];

        switch ($sort) {
            case 'terlama':
                $query->oldest('id');
                break;
            case 'az':
                $query->orderBy('title');
                break;
            case 'tanggal':
                $query->orderByDesc('project_date')->orderByDesc('id');
                break;
            default:
                $query->latest('id');
                break;
        }

        $projects = $query->paginate($perPage)->withQueryString();

        $latestProjects = Project::published()->latest('id')->take(5)->get();
        $authors = Project::select('author')
            ->when(! $isAdmin, fn ($q) => $q->published())
            ->distinct()
            ->whereNotNull('author')
            ->orderBy('author')
            ->pluck('author');
        $categories = Cache::remember('portfolio.categories', 3600, fn () => Category::orderBy('name')->get());
        $technologies = Cache::remember('portfolio.technologies', 3600, fn () => Technology::orderBy('name')->get());
        $trashedCount = $isAdmin ? Project::onlyTrashed()->count() : 0;

        return view('projects.index', compact(
            'projects',
            'latestProjects',
            'authors',
            'categories',
            'technologies',
            'selectedAuthor',
            'selectedStatus',
            'selectedCategory',
            'selectedTechnology',
            'search',
            'sort',
            'perPage',
            'trashedCount',
            'stats'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create', [
            'categories' => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    private function validateProject(Request $request): array
    {
        if (is_string($request->input('price')) && preg_match('/^\d+$/', $request->input('price'))) {
            $request->merge(['price' => (string) (int) $request->input('price')]);
        }

        return $request->validate([
            'title' => 'required|string|min:5|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'tech' => 'nullable|string|max:200',
            'author' => 'required|string|max:120',
            'price' => 'required|integer|min:0',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $project = Project::create($validated);
        $project->technologies()->sync($technologyIds);
        Cache::forget('portfolio.featured');

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        abort_if($project->status !== 'published' && request()->user()?->role !== 'admin', 404);

        $project->load(['category', 'technologies', 'images']);

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::with('technologies')->findOrFail($id);

        return view('projects.edit', [
            'project' => $project,
            'categories' => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $this->validateProject($request);

        $project = Project::findOrFail($id);
        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        } elseif ($request->boolean('remove_thumbnail') && $project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
            $validated['thumbnail'] = null;
        }

        $project->update($validated);
        $project->technologies()->sync($technologyIds);
        Cache::forget('portfolio.featured');

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage (soft delete).
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        Cache::forget('portfolio.featured');

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project dipindahkan ke Trash.');
    }

    /**
     * Display soft-deleted projects.
     */
    public function trash()
    {
        $projects = Project::onlyTrashed()->latest('deleted_at')->get();

        return view('projects.trash', compact('projects'));
    }

    /**
     * Restore a soft-deleted project.
     */
    public function restore(string $id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();
        Cache::forget('portfolio.featured');

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    /**
     * Permanently delete a soft-deleted project.
     */
    public function forceDelete(string $id)
    {
        $project = Project::onlyTrashed()->with('images')->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->forceDelete();
        Cache::forget('portfolio.featured');

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project dihapus permanen.');
    }
}
