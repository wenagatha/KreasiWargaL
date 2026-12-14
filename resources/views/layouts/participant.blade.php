@extends('layouts.app')

@section('body')
@php
    $initials = collect(preg_split('/\s+/', trim($authUser->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp
<div class="app">
  <aside class="side" aria-label="Menu peserta">
    <x-logo />
    <nav>
      <p class="grp">Menu peserta</p>
      <ul>
        <li><a href="{{ route('beranda') }}" @if (request()->routeIs('beranda')) aria-current="page" @endif><x-icon name="flag" />Kompetisi pilihan</a></li>
        @if (request()->routeIs('lomba.register'))
          <li class="subnav-item"><a href="{{ route('lomba.register', request()->route('competition')) }}" aria-current="page"><x-icon name="file" />Form Pendaftaran</a></li>
        @endif
        <li><a href="{{ route('participant.profile') }}"><x-icon name="user" />Edit Profil</a></li>
        <li><a href="{{ route('participant.history') }}"><x-icon name="folder" />Riwayat</a></li>
      </ul>
    </nav>
    <div class="help">
      <b>Butuh bantuan?</b>
      Baca ketentuan di halaman tiap kompetisi, atau tanyakan ke panitia RT/RW kamu.
    </div>
  </aside>

  <div style="min-width:0">
    <header class="topbar">
      <div class="right">
        @if ($showNotificationPopover ?? false)
          <div class="notification-popover" data-notification-popover>
            <button type="button" class="iconbtn" aria-label="Notifikasi" aria-expanded="false" data-notification-toggle>
              <x-icon name="bell" />
              @if ($unreadCount)<span class="pip"></span>@endif
            </button>
            <div class="notification-sheet" data-notification-sheet hidden>
              <div class="notification-sheet-head">
                <h2>Notifikasi</h2>
                <a href="{{ route('participant.notifications') }}">Lihat semua</a>
              </div>
              @forelse ($notifications as $notification)
                <article>
                  <p>{{ $notification->pesan }}</p>
                  <small>{{ $notification->created_at->diffForHumans() }}</small>
                </article>
              @empty
                <p class="muted">Belum ada notifikasi.</p>
              @endforelse
              @if ($notifications->isNotEmpty())
                <form method="post" action="{{ route('participant.notifications.read') }}">
                  @csrf
                  <button type="submit" class="notification-read">Tandai semua dibaca</button>
                </form>
              @endif
            </div>
          </div>
        @endif
        <a class="avatar" href="{{ route('participant.profile') }}" aria-label="Profil {{ $authUser->name }}">
          @if ($authUser->foto_profil)
            <img src="{{ route('profil.foto', $authUser) }}" width="40" height="40" alt="Foto profil {{ $authUser->name }}" loading="lazy">
          @else
            {{ $initials }}
          @endif
        </a>
        <div class="who"><b>{{ $authUser->name }}</b>{{ $authUser->email }}</div>
      </div>
    </header>

    <main class="main">
      <x-flash in-app />
      @yield('content')
    </main>
  </div>
</div>
@endsection
