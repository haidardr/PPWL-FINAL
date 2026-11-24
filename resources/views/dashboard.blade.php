@extends('layouts.app')
@section('title', 'Dashboard - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>Dashboard</h1>
      <a href="{{ route('projects.index') }}" class="btn">Kelola Projects</a>
    </div>

    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="stats-grid dashboard-stats">
      <x-stat-card label="Total Projects" :value="$totalProjects" />
      <x-stat-card label="Published" :value="$publishedProjects" color="stat-green" />
      <x-stat-card label="Draft" :value="$draftProjects" color="stat-amber" />
      <x-stat-card label="Gallery Images" :value="$totalGalleryImages" color="stat-purple" />
      <x-stat-card label="Trash" :value="$trashedProjects" color="stat-red" />
      <x-stat-card label="Messages" :value="$totalMessages" />
      <x-stat-card label="Unread Messages" :value="$unreadMessages" color="stat-amber" />
      <x-stat-card label="Pending Jobs" :value="$pendingJobs" color="stat-purple" />
      <x-stat-card label="Failed Jobs" :value="$failedJobs" color="stat-red" />
    </div>

    @if (auth()->user()?->role === 'admin')
      <div class="project-card dashboard-stats">
        <div class="section-header">
          <h2>Status Cache Portfolio</h2>
          <form action="{{ route('dashboard.cache-clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm">Bersihkan Cache</button>
          </form>
        </div>
        <div class="form-actions">
          <span class="badge {{ $cacheFeatured ? 'badge-published' : 'badge-draft' }}">
            portfolio.featured: {{ $cacheFeatured ? 'Cached' : 'Kosong' }}
          </span>
          <span class="badge {{ $cacheCategories ? 'badge-published' : 'badge-draft' }}">
            portfolio.categories: {{ $cacheCategories ? 'Cached' : 'Kosong' }}
          </span>
          <span class="badge {{ $cacheTechnologies ? 'badge-published' : 'badge-draft' }}">
            portfolio.technologies: {{ $cacheTechnologies ? 'Cached' : 'Kosong' }}
          </span>
        </div>
      </div>
    @endif

    <div class="latest-section">
      <h2>5 Project Terbaru</h2>
      <div class="latest-grid">
        @forelse ($latestProjects as $project)
          <div class="project-card latest-card">
            <h3>
              <a href="{{ route('projects.show', $project) }}" class="project-link">
                {{ $project->title }}
              </a>
            </h3>
            <p class="latest-meta">{{ $project->author }}</p>
            <span class="badge badge-{{ $project->status }}">{{ $project->status }}</span>
          </div>
        @empty
          <p>Belum ada project.</p>
        @endforelse
      </div>
    </div>
  </div>
</section>
@endsection
