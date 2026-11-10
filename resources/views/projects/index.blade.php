@extends('layouts.app')
@section('title', 'Projects - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>My Projects</h1>
      @if (auth()->user()?->role === 'admin')
        <div class="form-actions">
          <a href="{{ route('projects.trash') }}" class="btn btn-secondary">
            Trash ({{ $trashedCount }})
          </a>
          <a href="{{ route('projects.create') }}" class="btn">Tambah Project</a>
        </div>
      @endif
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
              <a href="{{ route('projects.show', $latest) }}" class="project-link">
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
        <label for="category">Kategori</label>
        <select name="category" id="category" onchange="this.form.submit()">
          <option value="">Semua Kategori</option>
          @foreach ($categories as $category)
            <option value="{{ $category->slug }}" {{ $selectedCategory === $category->slug ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="filter-group">
        <label for="technology">Teknologi</label>
        <select name="technology" id="technology" onchange="this.form.submit()">
          <option value="">Semua Teknologi</option>
          @foreach ($technologies as $technology)
            <option value="{{ $technology->slug }}" {{ $selectedTechnology === $technology->slug ? 'selected' : '' }}>
              {{ $technology->name }}
            </option>
          @endforeach
        </select>
      </div>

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

      @if (auth()->user()?->role === 'admin')
        <div class="filter-group">
          <label for="status">Status</label>
          <select name="status" id="status" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="published" {{ $selectedStatus === 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
          </select>
        </div>
      @endif

      <div class="filter-group">
        <label for="sort">Urutkan</label>
        <select name="sort" id="sort" onchange="this.form.submit()">
          <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
          <option value="terlama" {{ $sort === 'terlama' ? 'selected' : '' }}>Terlama</option>
          <option value="az" {{ $sort === 'az' ? 'selected' : '' }}>Judul A-Z</option>
          <option value="tanggal" {{ $sort === 'tanggal' ? 'selected' : '' }}>Tanggal Project</option>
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
            placeholder="Cari judul atau deskripsi..."
          >
          <button type="submit" class="btn">Cari</button>
          @if ($selectedAuthor || $selectedStatus || $selectedCategory || $selectedTechnology || $search || $sort !== 'terbaru' || $perPage !== 10)
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">Reset</a>
          @endif
        </div>
      </div>
    </form>

    <p class="result-count">{{ $projects->total() }} hasil ditemukan</p>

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
              <th>Kategori</th>
              <th>Klien</th>
              @if (auth()->user()?->role === 'admin')
                <th>Status</th>
              @endif
              <th>Teknologi</th>
              <th>Harga</th>
              @if (auth()->user()?->role === 'admin')
                <th>Aksi</th>
              @endif
            </tr>
          </thead>
          <tbody>
            @foreach ($projects as $index => $project)
              <tr>
                <td>{{ $projects->firstItem() + $index }}</td>
                <td>
                  <a href="{{ route('projects.show', $project) }}" class="table-thumb-link">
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
                  <a href="{{ route('projects.show', $project) }}" class="project-link">
                    <strong>{{ $project->title }}</strong>
                  </a>
                </td>
                <td>{{ $project->category?->name ?? '-' }}</td>
                <td>{{ $project->author }}</td>
                @if (auth()->user()?->role === 'admin')
                  <td><span class="badge badge-{{ $project->status }}">{{ $project->status }}</span></td>
                @endif
                <td>{{ $project->technologies->isNotEmpty() ? $project->technologies->pluck('name')->join(', ') : ($project->tech ?? '-') }}</td>
                <td>Rp {{ number_format($project->price, 0, ',', '.') }}</td>
                @if (auth()->user()?->role === 'admin')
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
                @endif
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
