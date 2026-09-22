@extends('layouts.app')
@section('title', $project->title . ' - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="project-card project-detail">
      <h1>{{ $project->title }}</h1>
      <small class="project-date">
        Penulis: {{ $project->author }} · Tanggal: {{ $project->created_at }}
      </small>
      <div class="project-tech">
        Rp {{ number_format($project->price, 0, ',', '.') }}
      </div>
      <p class="project-description">{{ $project->description }}</p>
      @if ($project->tech)
        <div class="project-tech">
          {{ $project->tech }}
        </div>
      @endif
      <div class="project-actions form-actions">
        <a href="{{ route('projects.edit', $project->id) }}" class="btn">Edit</a>
        <form
          action="{{ route('projects.destroy', $project->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus project ini?')"
        >
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Projects</a>
      </div>
    </div>
  </div>
</section>
@endsection
