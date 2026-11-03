@extends('layouts.app')
@section('title', $project->title . ' - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="project-card project-detail">
      @if ($project->thumbnail)
        <img
          src="{{ asset('storage/' . $project->thumbnail) }}"
          alt="{{ $project->title }}"
          class="project-thumbnail"
        >
      @endif

      <h1>{{ $project->title }}</h1>
      <small class="project-date">
        Klien: {{ $project->author }} · Status: {{ $project->status }} · Tanggal: {{ $project->created_at }}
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
        @if (auth()->user()?->role === 'admin')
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
        @endif
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Projects</a>
      </div>
    </div>

    <div class="gallery-section">
      <h2>Gallery ({{ $project->images->count() }}/10)</h2>

      @if (auth()->user()?->role === 'admin')
        <form
          action="{{ route('projects.gallery.store', $project->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="project-form gallery-upload-form"
        >
          @csrf
          <div class="form-group">
            <label for="images">Upload Gambar Gallery (maks 10, min lebar 800px)</label>
            <input type="file" id="images" name="images[]" accept="image/*" multiple required>
            @error('images')
              <p class="form-error">{{ $message }}</p>
            @enderror
            @error('images.*')
              <p class="form-error">{{ $message }}</p>
            @enderror
          </div>
          <button type="submit" class="btn">Upload Gallery</button>
        </form>
      @endif

      @if ($project->images->isEmpty())
        <p class="latest-meta">Belum ada gambar gallery.</p>
      @else
        <div class="gallery-grid">
          @foreach ($project->images as $img)
            <div class="project-card gallery-card">
              <img
                src="{{ asset('storage/' . $img->image) }}"
                alt="{{ $img->caption ?: $project->title }}"
                class="gallery-image"
              >
              @if ($img->caption)
                <p class="gallery-caption">{{ $img->caption }}</p>
              @endif

              @if (auth()->user()?->role === 'admin')
                <form
                  action="{{ route('projects.gallery.update', [$project->id, $img->id]) }}"
                  method="POST"
                  class="gallery-caption-form"
                >
                  @csrf
                  @method('PUT')
                  <input
                    type="text"
                    name="caption"
                    value="{{ $img->caption }}"
                    placeholder="Tambah caption..."
                  >
                  <button type="submit" class="btn btn-sm">Simpan</button>
                </form>

                <form
                  action="{{ route('projects.gallery.destroy', [$project->id, $img->id]) }}"
                  method="POST"
                  onsubmit="return confirm('Hapus gambar ini?')"
                >
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger">Hapus Gambar</button>
                </form>
              @endif
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
