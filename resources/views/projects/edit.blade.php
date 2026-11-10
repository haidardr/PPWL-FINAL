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
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id">
          <option value="">Pilih kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->id }}" {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
        @error('category_id')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="short_description">Ringkasan Singkat (opsional)</label>
        <input
          type="text"
          id="short_description"
          name="short_description"
          value="{{ old('short_description', $project->short_description) }}"
        >
        @error('short_description')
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
        <label for="status">Status</label>
        <select id="status" name="status">
          <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
          <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
        @error('status')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      @php
        $selectedTechIds = old('technologies', $project->technologies->pluck('id')->all());
      @endphp
      <div class="form-group">
        <label>Teknologi</label>
        <div class="checkbox-group">
          @foreach ($technologies as $technology)
            <label class="checkbox-item">
              <input
                type="checkbox"
                name="technologies[]"
                value="{{ $technology->id }}"
                {{ in_array($technology->id, $selectedTechIds) ? 'checked' : '' }}
              >
              {{ $technology->name }}
            </label>
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label for="project_date">Tanggal Project (opsional)</label>
        <input type="date" id="project_date" name="project_date" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}">
      </div>

      <div class="form-group">
        <label for="project_url">Project URL (opsional)</label>
        <input type="url" id="project_url" name="project_url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://...">
        @error('project_url')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="repository_url">Repository URL (opsional)</label>
        <input type="url" id="repository_url" name="repository_url" value="{{ old('repository_url', $project->repository_url) }}" placeholder="https://github.com/...">
        @error('repository_url')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group form-checkbox">
        <label>
          <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
          Tandai sebagai Featured Project
        </label>
      </div>

      <x-photo-upload-field
        name="thumbnail"
        id="thumbnail"
        label="Thumbnail (opsional, min 400x300)"
        :max-size-mb="2"
        :min-width="400"
        :min-height="300"
        :current-url="$project->thumbnail ? asset('storage/' . $project->thumbnail) : null"
        :current-name="$project->title"
        remove-input-name="remove_thumbnail"
      />

      <div class="form-actions">
        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</section>
@endsection
