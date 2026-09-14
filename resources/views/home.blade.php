@extends('layouts.app')
@section('title', 'Home - My Portfolio')
@section('content')
<section class="hero">
  <div class="container hero-content">
    <div class="hero-text">
      <h1>
        Halo, Saya Haidar Daffa
      </h1>
      <h2>
        Front-End Developer
      </h2>
      <p>
        Saya adalah seorang mahasiswa yang memiliki ketertarikan
        pada dunia Front-End Development. Saya senang mengubah ide
        dan konsep menjadi website yang modern, responsif, interaktif,
        dan nyaman digunakan.
      </p>
      <p>
        Dengan memanfaatkan HTML, CSS, JavaScript, serta teknologi
        web lainnya, saya terus belajar dan mengembangkan kemampuan
        untuk menciptakan tampilan website yang menarik sekaligus
        fungsional.
      </p>
      <a href="{{ route('projects.index') }}" class="btn">
        Lihat Project Saya
      </a>
    </div>
  </div>
</section>
@endsection


