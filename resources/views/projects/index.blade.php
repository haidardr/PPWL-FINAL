@extends('layouts.app')
@section('title', 'Projects - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>My Projects</h1>
      <div class="form-actions">
        <a href="{{ route('projects.trash') }}" class="btn btn-secondary">
          Trash ({{ $trashedCount }})
        </a>
        <a href="{{ route('projects.create') }}" class="btn">Tambah Project</a>
      </div>
    </div>

    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    <div class="latest-section">
      <h2>5 Project Terbaru</h2>
      <div class="latest-grid">
        @forelse ($latestProjects as $latest)
          <div class="project-card latest-card">
            <h3>
              <a href="{{ route('projects.show', $latest->id) }}" class="project-link">
                {{ $latest->title }}
              </a>
            </h3>
            <p class="latest-meta">{{ $latest->author }}</p>
            <div class="project-tech">Rp {{ number_format($latest->price, 0, ',', '.') }}</div>
          </div>
        @empty
          <p>Belum ada project terbaru.</p>
        @endforelse
      </div>
    </div>

    <form action="{{ route('projects.index') }}" method="GET" class="filter-bar">
      <div class="filter-group">
        <label for="author">Filter Klien</label>
        <select name="author" id="author" onchange="this.form.submit()">
          <option value="">Semua Klien</option>
          @foreach ($authors as $author)
            <option value="{{ $author }}" {{ $selectedAuthor === $author ? 'selected' : '' }}>
              {{ $author }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="filter-group">
        <label for="status">Status</label>
        <select name="status" id="status" onchange="this.form.submit()">
          <option value="">Semua Status</option>
          <option value="published" {{ $selectedStatus === 'published' ? 'selected' : '' }}>Published</option>
          <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
      </div>

      <div class="filter-group">
        <label for="per_page">Per Halaman</label>
        <select name="per_page" id="per_page" onchange="this.form.submit()">
          @foreach ([5, 10, 25] as $size)
            <option value="{{ $size }}" {{ $perPage === $size ? 'selected' : '' }}>{{ $size }}</option>
          @endforeach
        </select>
      </div>

      <div class="search-group">
        <label for="search">Cari Judul</label>
        <div class="search-input-wrap">
          <input
            type="text"
            name="search"
            id="search"
            value="{{ $search }}"
            placeholder="Cari judul project..."
          >
          <button type="submit" class="btn">Cari</button>
          @if ($selectedAuthor || $selectedStatus || $search || $perPage !== 10)
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
          @endif
        </div>
      </div>
    </form>

    @if ($projects->isEmpty())
      <div class="empty-state">
        <p>Project tidak ditemukan.</p>
      </div>
    @else
      <div class="table-wrap">
        <table class="projects-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Thumbnail</th>
              <th>Judul</th>
              <th>Klien</th>
              <th>Status</th>
              <th>Tech</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($projects as $index => $project)
              <tr>
                <td>{{ $projects->firstItem() + $index }}</td>
                <td>
                  <a href="{{ route('projects.show', $project->id) }}" class="table-thumb-link">
                    @if ($project->thumbnail)
                      <img
                        src="{{ asset('storage/' . $project->thumbnail) }}"
                        alt="{{ $project->title }}"
                        class="table-thumb"
                      >
                    @else
                      <span class="table-thumb-placeholder" aria-hidden="true">No Img</span>
                    @endif
                  </a>
                </td>
                <td>
                  <a href="{{ route('projects.show', $project->id) }}" class="project-link">
                    <strong>{{ $project->title }}</strong>
                  </a>
                </td>
                <td>{{ $project->author }}</td>
                <td><span class="badge badge-{{ $project->status }}">{{ $project->status }}</span></td>
                <td>{{ $project->tech ?? '-' }}</td>
                <td>Rp {{ number_format($project->price, 0, ',', '.') }}</td>
                <td class="table-actions">
                  <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm">Edit</a>
                  <form
                    action="{{ route('projects.destroy', $project->id) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus project ini?')"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="pagination-wrap">
        <div class="pagination-info">
          <span class="pagination-info-item">Halaman : {{ $projects->currentPage() }}</span>
          <span class="pagination-info-item">Jumlah Data : {{ $projects->total() }}</span>
          <span class="pagination-info-item">Data Per Halaman : {{ $projects->perPage() }}</span>
        </div>
        <div class="pagination-links">
          {{ $projects->links() }}
        </div>
      </div>
    @endif

    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-label">Total Project</span>
        <strong class="stat-value">{{ $stats['total'] }}</strong>
      </div>
      <div class="stat-card">
        <span class="stat-label">Total Harga</span>
        <strong class="stat-value">Rp {{ number_format($stats['total_price'], 0, ',', '.') }}</strong>
      </div>
      <div class="stat-card">
        <span class="stat-label">Harga Tertinggi</span>
        <strong class="stat-value">Rp {{ number_format($stats['max_price'], 0, ',', '.') }}</strong>
      </div>
      <div class="stat-card">
        <span class="stat-label">Harga Terendah</span>
        <strong class="stat-value">Rp {{ number_format($stats['min_price'], 0, ',', '.') }}</strong>
      </div>
    </div>
  </div>
</section>
@endsection
