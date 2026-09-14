@extends('layouts.app')
@section('title', 'Projects - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>My Projects</h1>
      <a href="{{ route('projects.create') }}" class="btn">Tambah Project</a>
    </div>

    @if(count($projects) > 0)
      <div class="projects">
        @foreach($projects as $project)
          <div class="project-card">
            <h2>
              <a href="{{ route('projects.show', $project->id) }}" class="project-link">
                {{ $project->title }}
              </a>
            </h2>
            <p>{{ $project->description }}</p>
            @if($project->tech)
              <div class="project-tech">
                {{ $project->tech }}
              </div>
            @endif
            <small class="project-date">Tanggal: {{ $project->created_at }}</small>
          </div>
        @endforeach
      </div>
    @else
      <p>Belum ada data project.</p>
    @endif
  </div>
</section>
@endsection
