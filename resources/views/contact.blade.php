@extends('layouts.app')
@section('title', 'Contact - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <h1>Hubungi Saya</h1>

    @if (session('success'))
      <div class="alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('contact.store') }}" method="POST" class="project-form">
      @csrf
      <div class="form-group">
        <label for="name">Nama</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        @error('name')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="subject">Subjek (opsional)</label>
        <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
        @error('subject')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="message">Pesan</label>
        <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
        @error('message')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-actions">
        <button type="submit" class="btn">Kirim Pesan</button>
      </div>
    </form>
  </div>
</section>
@endsection
