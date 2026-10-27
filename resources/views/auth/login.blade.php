@extends('layouts.app')
@section('title', 'Login - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <div class="auth-container">
    <h1>Login</h1>
    <form action="{{ route('login') }}" method="POST" class="project-form">
      @csrf
      <div class="form-group">
        <label for="email">Email</label>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          required
          autofocus
        >
        @error('email')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          required
        >
        @error('password')
          <p class="form-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="form-group form-checkbox">
        <label>
          <input type="checkbox" name="remember"> Remember me
        </label>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn">Login</button>
      </div>
    </form>
    </div>
  </div>
</section>
@endsection
