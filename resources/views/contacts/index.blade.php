@extends('layouts.app')
@section('title', 'Messages - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="section-header">
      <h1>Messages</h1>
      <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>

    @if ($contacts->isEmpty())
      <div class="empty-state">
        <p>Belum ada pesan masuk.</p>
      </div>
    @else
      <div class="table-wrap">
        <table class="projects-table">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Email</th>
              <th>Subjek</th>
              <th>Status</th>
              <th>Waktu Kirim</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($contacts as $index => $contact)
              <tr>
                <td>{{ $contacts->firstItem() + $index }}</td>
                <td><strong>{{ $contact->name }}</strong></td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->subject ?? '-' }}</td>
                <td>
                  <span class="badge {{ $contact->is_read ? 'badge-published' : 'badge-draft' }}">
                    {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
                  </span>
                </td>
                <td>{{ $contact->created_at }}</td>
                <td class="table-actions">
                  <a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm">Baca</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="pagination-links">
        {{ $contacts->links() }}
      </div>
    @endif
  </div>
</section>
@endsection
