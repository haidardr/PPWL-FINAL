@extends('layouts.app')
@section('title', 'Dashboard - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>Dashboard</h1>
      <a href="{{ route('projects.index') }}" class="btn">Kelola Projects</a>
    </div>

    <div class="stats-grid dashboard-stats">
      <x-stat-card label="Total Projects" :value="$totalProjects" />
      <x-stat-card label="Published" :value="$publishedProjects" color="stat-green" />
      <x-stat-card label="Draft" :value="$draftProjects" color="stat-amber" />
      <x-stat-card label="Gallery Images" :value="$totalGalleryImages" color="stat-purple" />
      <x-stat-card label="Trash" :value="$trashedProjects" color="stat-red" />
      <x-stat-card label="Messages" :value="$totalMessages" />
      <x-stat-card label="Unread Messages" :value="$unreadMessages" color="stat-amber" />
    </div>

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
