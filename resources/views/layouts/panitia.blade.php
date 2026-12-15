@extends('layouts.app')

@section('body')
<div class="app">
  <aside class="side admin" aria-label="Menu panitia">
    <x-logo :href="route('home')" />
    <nav>
      <p class="grp">Panitia</p>
      <ul>
        <li><a href="{{ route('panitia.dashboard') }}"><x-icon name="dash" />Dashboard</a></li>
        <li>
        <a href="{{ route('panitia.lomba.index') }}">
            <x-icon name="trophy" />
            Kelola Lomba
        </a>
        </li>
        <li><a href="{{ route('panitia.karya.index') }}"><x-icon name="folder" />Karya Peserta</a></li>
        <li><a href="{{ route('panitia.detector.index') }}"><x-icon name="eye" />AI Detector</a></li>
        <li><a href="{{ route('panitia.candidates.index') }}"><x-icon name="star" />Kandidat</a></li>
        <li><a href="{{ route('panitia.winners.index') }}"><x-icon name="trophy" />Pemenang</a></li>
        <li><a href="{{ route('panitia.announcements.index') }}"><x-icon name="megaphone" />Pengumuman</a></li>
        <li><a href="{{ route('panitia.notifications') }}"><x-icon name="bell" />Notifikasi</a></li>
        <li><a href="{{ route('panitia.history') }}"><x-icon name="folder" />Riwayat</a></li>
        <li><a href="{{ route('panitia.profile') }}"><x-icon name="user" />Profil</a></li>
        <li><form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="logout"><x-icon name="logout" />Keluar</button></form></li>
      </ul>
    </nav>
  </aside>
  <div style="min-width:0">
    <main class="main"><x-flash in-app />@yield('content')</main>
  </div>
</div>
@endsection
