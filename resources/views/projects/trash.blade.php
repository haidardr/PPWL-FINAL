@extends('layouts.app')
@section('title', 'Trash Projects - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>Trash Projects</h1>
      <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali ke Projects</a>
    </div>

    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($projects->isEmpty())
      <div class="empty-state">
        <p>Tidak ada project di Trash.</p>
      </div>
    @else
      <div class="table-wrap">
        <table class="projects-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Penulis</th>
              <th>Status</th>
              <th>Dihapus Pada</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($projects as $index => $project)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $project->title }}</strong></td>
                <td>{{ $project->author }}</td>
                <td><span class="badge badge-{{ $project->status }}">{{ $project->status }}</span></td>
                <td>{{ $project->deleted_at }}</td>
                <td class="table-actions">
                  <form action="{{ route('projects.restore', $project->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm">Restore</button>
                  </form>
                  <form
                    action="{{ route('projects.force-delete', $project->id) }}"
                    method="POST"
                    onsubmit="return confirm('Hapus permanen project ini? Tindakan ini tidak bisa dibatalkan.')"
                  >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">Hapus Permanen</button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</section>
@endsection
