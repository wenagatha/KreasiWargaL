@extends('layouts.app')

@section('body')
<header class="pnav">
  <div class="wrap">
    <x-logo />
    <nav aria-label="Navigasi utama">
      <ul>
        <li><a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a></li>
        <li><a href="{{ route('competitions.index') }}" @if (request()->routeIs('competitions.*')) aria-current="page" @endif>Kompetisi</a></li>
        <li><a href="{{ route('gallery.index') }}" @if (request()->routeIs('gallery.*')) aria-current="page" @endif>Galeri Karya</a></li>
        <li><a href="{{ route('announcements.index') }}" @if (request()->routeIs('announcements.*')) aria-current="page" @endif>Pengumuman</a></li>
        <li><a href="{{ route('home') }}#cara-ikut">Cara Ikut</a></li>
      </ul>
    </nav>
    <div class="actions">
      @if ($authUser)
        <x-button :href="route('dashboard')" small>Dashboard <x-icon name="arrow" /></x-button>
      @else
        <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
        <a href="{{ route('signup') }}" class="btn btn-primary btn-sm">Daftar Gratis</a>
      @endif
      <details class="mnav">
        <summary aria-label="Buka menu"><x-icon name="menu" /></summary>
        <div class="sheet">
          <a href="{{ route('home') }}">Beranda</a>
          <a href="{{ route('competitions.index') }}">Kompetisi</a>
          <a href="{{ route('gallery.index') }}">Galeri Karya</a>
          <a href="{{ route('announcements.index') }}">Pengumuman</a>
          <a href="{{ route('home') }}#cara-ikut">Cara Ikut</a>
          <hr>
          @if ($authUser)
            <a href="{{ route('dashboard') }}">Dashboard</a>
          @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('signup') }}">Daftar Gratis</a>
          @endif
        </div>
      </details>
    </div>
  </div>
</header>

<x-flash />

<main>
  @yield('content')
</main>

<footer class="pf">
  <div class="wrap">
    <div class="pf-grid">
      <div>
        <x-logo />
        <p style="margin-top:12px;font-size:14px">Platform kreativitas warga untuk perlombaan, pengumpulan karya digital, dan penilaian di lingkungan RT/RW.</p>
      </div>
      <div><h4>Jelajahi</h4><ul><li><a href="{{ route('competitions.index') }}">Kompetisi</a></li><li><a href="{{ route('gallery.index') }}">Galeri Karya</a></li><li><a href="{{ route('announcements.index') }}">Pengumuman</a></li><li><a href="{{ route('home') }}#cara-ikut">Cara Ikut</a></li></ul></div>
      <div><h4>Akun</h4><ul>
        @if ($authUser)
          <li><a href="{{ route('dashboard') }}">Dashboard</a></li><li><a href="{{ route('profile') }}">Profil</a></li>
        @else
          <li><a href="{{ route('login') }}">Masuk</a></li><li><a href="{{ route('signup') }}">Daftar</a></li>
        @endif
        <li><a href="{{ route('admin.login') }}">Masuk panitia</a></li>
      </ul></div>
    </div>
    <p class="copy">© {{ date('Y') }} KreasiWarga. Dibuat untuk warga, oleh warga.</p>
  </div>
</footer>
@endsection
