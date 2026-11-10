@extends('layouts.app')
@section('title', $project->title . ' - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="project-show-layout">
      <div class="project-card project-detail">
        @if ($project->thumbnail)
          <img
            src="{{ asset('storage/' . $project->thumbnail) }}"
            alt="{{ $project->title }}"
            class="project-thumbnail"
            data-lightbox-group="project-photos"
            data-lightbox-caption="{{ $project->title }}"
          >
        @endif

      <h1>{{ $project->title }}</h1>
      <div class="project-meta-pills">
        <span class="project-meta-pill">Klien: <strong>{{ $project->author }}</strong></span>
        @if ($project->category)
          <span class="project-meta-pill">{{ $project->category->name }}</span>
        @endif
        <span class="badge badge-{{ $project->status }}">{{ $project->status }}</span>
        @if ($project->project_date)
          <span class="project-meta-pill">{{ $project->project_date->format('d M Y') }}</span>
        @endif
      </div>
      @if ($project->short_description)
        <p class="latest-meta">{{ $project->short_description }}</p>
      @endif
      <div class="project-tech">
        Rp {{ number_format($project->price, 0, ',', '.') }}
      </div>
      <p class="project-description">{{ $project->description }}</p>
      @if ($project->technologies->isNotEmpty())
        <div class="project-tech">
          {{ $project->technologies->pluck('name')->join(' · ') }}
        </div>
      @elseif ($project->tech)
        <div class="project-tech">
          {{ $project->tech }}
        </div>
      @endif
      <div class="project-actions">
        <div class="form-actions">
          @if ($project->project_url)
            <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn btn-sm">Demo</a>
          @endif
          @if ($project->repository_url)
            <a href="{{ $project->repository_url }}" target="_blank" rel="noopener" class="btn btn-sm">Repository</a>
          @endif
          @if (auth()->user()?->role === 'admin')
            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-soft-primary">Edit</a>
            <form
              action="{{ route('projects.destroy', $project->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus project ini?')"
            >
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
            </form>
          @endif
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-secondary">Kembali ke Projects</a>
      </div>
    </div>

    <div class="gallery-section">
      <h2>Gallery ({{ $project->images->count() }}/10)</h2>

      @if (auth()->user()?->role === 'admin')
        @php
          $remainingGallerySlots = max(0, 10 - $project->images->count());
        @endphp
        @if ($remainingGallerySlots > 0)
          <form
            action="{{ route('projects.gallery.store', $project->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="project-form gallery-upload-form"
          >
            @csrf
            <x-photo-upload-field
              name="images[]"
              id="images"
              label="Upload Gambar Gallery (sisa {{ $remainingGallerySlots }} dari 10, min lebar 800px)"
              :multiple="true"
              :max-files="$remainingGallerySlots"
              :max-size-mb="4"
              :min-width="800"
              :required="true"
              error-key="images"
            />
            <button type="submit" class="btn">Upload Gallery</button>
          </form>
        @else
          <div class="project-form gallery-upload-form">
            <p class="latest-meta" style="margin-bottom: 0;">Gallery sudah penuh (10/10). Hapus gambar yang ada jika ingin mengunggah gambar baru.</p>
          </div>
        @endif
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
                data-lightbox-group="project-photos"
                data-lightbox-caption="{{ $img->caption ?: $project->title }}"
              >
              @if (auth()->user()?->role === 'admin')
                <div class="gallery-card-controls">
                  <form
                    id="gallery-caption-form-{{ $img->id }}"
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
                      aria-label="Caption gambar"
                    >
                  </form>

                  <div class="gallery-card-actions">
                    <button
                      type="submit"
                      form="gallery-caption-form-{{ $img->id }}"
                      class="btn btn-sm btn-soft-primary"
                    >
                      Simpan
                    </button>

                    <form
                      action="{{ route('projects.gallery.destroy', [$project->id, $img->id]) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus gambar ini?')"
                    >
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                    </form>
                  </div>
                </div>
              @elseif ($img->caption)
                <p class="gallery-caption">{{ $img->caption }}</p>
              @endif
            </div>
          @endforeach
        </div>
      @endif
    </div>
    </div>
  </div>
</section>
@endsection
