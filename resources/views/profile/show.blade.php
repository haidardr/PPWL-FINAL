@extends('layouts.app')
@section('title', 'Profile Saya - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="project-card project-detail">
      <h1>Profile Saya</h1>
      <p class="project-description">
        <strong>Nama:</strong> {{ auth()->user()->name }}
      </p>
      <p>
        <strong>Email:</strong> {{ auth()->user()->email }}
      </p>
      <p>
        <strong>Role:</strong> <span class="badge badge-published">{{ auth()->user()->role }}</span>
      </p>
      <div class="project-actions form-actions">
        <a href="{{ route('projects.index') }}" class="btn">Kelola Projects</a>
      </div>
    </div>
  </div>
</section>
@endsection
