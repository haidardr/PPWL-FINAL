@extends('layouts.app')
@section('title', 'Detail Pesan - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="project-card project-detail">
      <h1>{{ $contact->subject ?: 'Tanpa Subjek' }}</h1>
      <small class="project-date">
        Dari: {{ $contact->name }} ({{ $contact->email }}) · {{ $contact->created_at }}
      </small>
      <p class="project-description">{{ $contact->message }}</p>
      <div class="project-actions form-actions">
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Kembali ke Messages</a>
      </div>
    </div>
  </div>
</section>
@endsection
