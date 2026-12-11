@extends('layouts.app')

@section('body')
<div class="app">
  <aside class="side admin" aria-label="Menu panitia">
    <x-logo :href="route('admin.dashboard')" />
    <nav>
      <p class="grp">Panitia<span class="badge-role">Admin</span></p>
      <ul>
        <li><a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard', 'admin.review')) aria-current="page" @endif><x-icon name="dash" />Dashboard</a></li>
        <li><a href="{{ route('admin.announcements') }}" @if (request()->routeIs('admin.announcements*')) aria-current="page" @endif><x-icon name="megaphone" />Pengumuman</a></li>
        <li><a href="{{ route('admin.gallery') }}" @if (request()->routeIs('admin.gallery*')) aria-current="page" @endif><x-icon name="eye" />Galeri Karya</a></li>
        <li><a href="{{ route('admin.notifications') }}" @if (request()->routeIs('admin.notifications')) aria-current="page" @endif><x-icon name="bell" />Aktivitas</a></li>
        <li><a href="{{ route('admin.profile') }}" @if (request()->routeIs('admin.profile')) aria-current="page" @endif><x-icon name="user" />Profil</a></li>
        <li><a href="{{ route('home') }}"><x-icon name="home" />Lihat situs</a></li>
        <li>
          <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="logout"><x-icon name="logout" />Keluar</button></form>
        </li>
      </ul>
    </nav>
    <div class="help"><b>Masuk sebagai</b>{{ $adminName ?? session('admin') }}</div>
  </aside>

  <div style="min-width:0">
    <main class="main">
      <x-flash in-app />
      @yield('content')
    </main>
  </div>
</div>
@endsection
