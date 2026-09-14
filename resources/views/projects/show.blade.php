@extends('layouts.app')
@section('title', $project->title . ' - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="project-card project-detail">
      <h1>{{ $project->title }}</h1>
      <small class="project-date">Tanggal: {{ $project->created_at }}</small>
      <p class="project-description">{{ $project->description }}</p>
      @if($project->tech)
        <div class="project-tech">
          {{ $project->tech }}
        </div>
      @endif
      <div class="project-actions">
        <a href="{{ route('projects.index') }}" class="btn">Kembali ke Projects</a>
      </div>
    </div>
  </div>
</section>
@endsection
