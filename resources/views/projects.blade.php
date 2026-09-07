@extends('layouts.app')
@section('title', 'Projects - My Portfolio')
@section('content')
<section class="page-section">
  <div class="container">
    <h1>My Projects</h1>
    <div class="projects">
      <div class="project-card">
        <h2>Website Portfolio</h2>
        <p>
          Website portfolio pribadi yang dirancang untuk menampilkan
          profil, kemampuan, serta berbagai project yang telah dibuat.
          Mengutamakan tampilan yang modern, responsif, dan nyaman
          digunakan.
        </p>
        <div class="project-tech">
          HTML · CSS · JavaScript · Laravel
        </div>
      </div>
      <div class="project-card">
        <h2>Web Data Management</h2>
        <p>
          Aplikasi web sederhana untuk mengelola data secara
          terstruktur. Project ini dibuat untuk memahami proses
          pengembangan aplikasi web serta penerapan CRUD dalam
          Laravel.
        </p>
        <div class="project-tech">
          Laravel · PHP · MySQL
        </div>
      </div>
      <div class="project-card">
        <h2>Modern Landing Page</h2>
        <p>
          Landing page dengan desain modern dan responsif yang
          berfokus pada tampilan antarmuka serta pengalaman pengguna.
          Dibuat untuk mengembangkan kemampuan dalam membangun
          website menggunakan teknologi Front-End.
        </p>
        <div class="project-tech">
          HTML · CSS · JavaScript
        </div>
      </div>
    </div>
  </div>
</section>
@endsection





