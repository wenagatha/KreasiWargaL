@extends('layouts.app')

@section('body')
@php
    $initials = collect(preg_split('/\s+/', trim($authUser->nama_depan.' '.($authUser->nama_belakang ?? ''))))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $fullName = trim($authUser->nama_depan.' '.($authUser->nama_belakang ?? ''));
@endphp
<div class="app">
  <aside class="side" aria-label="Menu peserta">
    <x-logo />
    <nav>
      <p class="grp">Menu peserta</p>
      <ul>
        <li><a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif><x-icon name="home" />Ringkasan</a></li>
        <li><a href="{{ route('my-competitions') }}" @if (request()->routeIs('my-competitions')) aria-current="page" @endif><x-icon name="flag" />Kompetisi Saya</a></li>
        <li><a href="{{ route('submit.choose') }}" @if (request()->routeIs('submit.choose', 'registration.*', 'work.*')) aria-current="page" @endif><x-icon name="upload" />Kirim Karya</a></li>
        <li><a href="{{ route('submissions') }}" @if (request()->routeIs('submissions')) aria-current="page" @endif><x-icon name="folder" />Riwayat Karya</a></li>
        <li><a href="{{ route('announcements.index') }}" @if (request()->routeIs('announcements.*')) aria-current="page" @endif><x-icon name="megaphone" />Pengumuman</a></li>
        <li><a href="{{ route('account.notifications') }}" @if (request()->routeIs('account.notifications')) aria-current="page" @endif><x-icon name="bell" />Notifikasi @if ($unreadCount)<span class="count">{{ $unreadCount }}</span>@endif</a></li>
        <li><a href="{{ route('profile') }}" @if (request()->routeIs('profile')) aria-current="page" @endif><x-icon name="user" />Profil</a></li>
        <li><a href="{{ route('gallery.index') }}"><x-icon name="eye" />Galeri Karya</a></li>
        <li><a href="{{ route('competitions.index') }}"><x-icon name="trophy" />Semua Kompetisi</a></li>
        <li>
          <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="logout"><x-icon name="logout" />Keluar</button></form>
        </li>
      </ul>
    </nav>
    <div class="help">
      <b>Butuh bantuan?</b>
      Baca ketentuan di halaman tiap kompetisi, atau tanyakan ke panitia RT/RW kamu.
    </div>
  </aside>

  <div style="min-width:0">
    <header class="topbar">
      <form class="search" method="get" action="{{ route('competitions.index') }}" role="search">
        <label for="q" class="sr-only">Cari kompetisi</label>
        <x-icon name="search" />
        <input id="q" name="q" class="input" type="search" placeholder="Cari kompetisi…" value="{{ request()->routeIs('competitions.index') ? request('q') : '' }}">
      </form>
      <div class="right">
        <a class="iconbtn" href="{{ route('account.notifications') }}" aria-label="Notifikasi{{ $unreadCount ? ', '.$unreadCount.' belum dibaca' : '' }}"><x-icon name="bell" />@if ($unreadCount)<span class="pip"></span>@endif</a>
        <a class="avatar" href="{{ route('profile') }}" aria-label="Profil {{ $fullName }}">{{ $initials }}</a>
        <div class="who"><b>{{ $fullName }}</b>{{ $authUser->email }}</div>
      </div>
    </header>

    <main class="main">
      <x-flash in-app />
      @yield('content')
    </main>
  </div>
</div>
@endsection
