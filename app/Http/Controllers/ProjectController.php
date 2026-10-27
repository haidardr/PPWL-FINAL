<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $selectedAuthor = $request->input('author');
        $selectedStatus = $request->input('status');
        $search = $request->input('search');
        $perPage = (int) $request->input('per_page', 10);

        if (! in_array($perPage, [5, 10, 25], true)) {
            $perPage = 10;
        }

        $query = Project::query();

        if ($selectedAuthor) {
            $query->where('author', $selectedAuthor);
        }

        if ($selectedStatus === 'published') {
            $query->published();
        } elseif ($selectedStatus === 'draft') {
            $query->where('status', 'draft');
        }

        if ($search) {
            $query->search($search);
        }

        $stats = [
            'total' => (clone $query)->count(),
            'total_price' => (clone $query)->sum('price'),
            'max_price' => (clone $query)->max('price') ?? 0,
            'min_price' => (clone $query)->min('price') ?? 0,
        ];

        $projects = $query
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $latestProjects = Project::published()->latest('id')->take(5)->get();
        $authors = Project::select('author')
            ->when(! $isAdmin, fn ($q) => $q->published())
            ->distinct()
            ->whereNotNull('author')
            ->orderBy('author')
            ->pluck('author');
        $trashedCount = $isAdmin ? Project::onlyTrashed()->count() : 0;

        return view('projects.index', compact(
            'projects',
            'latestProjects',
            'authors',
            'selectedAuthor',
            'selectedStatus',
            'search',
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
        return view('projects.create');
    }

    private function validateProject(Request $request): array
    {
        if (is_string($request->input('price')) && preg_match('/^\d+$/', $request->input('price'))) {
            $request->merge(['price' => (string) (int) $request->input('price')]);
        }

        return $request->validate([
            'title' => 'required|string|min:5|max:200',
            'description' => 'required|string|min:10',
            'tech' => 'nullable|string|max:200',
            'author' => 'required|string|max:120',
            'price' => 'required|integer|min:0',
            'status' => 'required|in:draft,published',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $this->validateProject($request);

        Project::create($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $this->validateProject($request);

        $project = Project::findOrFail($id);
        $project->update($validated);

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

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    /**
     * Permanently delete a soft-deleted project.
     */
    public function forceDelete(string $id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->forceDelete();

        return redirect()
            ->route('projects.trash')
            ->with('success', 'Project dihapus permanen.');
    }
}
