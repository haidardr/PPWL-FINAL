@extends('layouts.app')
@section('title', 'Edit Project - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <h1>Edit Project</h1>
    <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="project-form">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label for="title">Title</label>
        <input
          type="text"
          id="title"
          name="title"
          value="{{ old('title', $project->title) }}"
          required
        >
        @error('title')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="author">Klien</label>
        <input
          type="text"
          id="author"
          name="author"
          value="{{ old('author', $project->author) }}"
          required
        >
        @error('author')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="price">Harga (Rp)</label>
        <input
          type="number"
          id="price"
          name="price"
          min="0"
          value="{{ old('price', $project->price) }}"
          required
        >
        @error('price')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea
          id="description"
          name="description"
          rows="5"
          required
        >{{ old('description', $project->description) }}</textarea>
        @error('description')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="tech">Tech Stack (opsional)</label>
        <input
          type="text"
          id="tech"
          name="tech"
          value="{{ old('tech', $project->tech) }}"
          placeholder="Contoh: Laravel · PHP · MySQL"
        >
        @error('tech')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
          <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        @error('status')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="thumbnail">Thumbnail (opsional, min 400x300)</label>
        @if ($project->thumbnail)
          <img
            src="{{ asset('storage/' . $project->thumbnail) }}"
            alt="{{ $project->title }}"
            class="project-thumb-preview"
          >
        @endif
        <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
        @error('thumbnail')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-actions">
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</section>
@endsection
