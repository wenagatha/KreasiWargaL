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
      </ul>
    </nav>
    <div class="side-foot">
      <button type="button" class="btn btn-danger side-foot-btn"
              onclick="this.closest('.side-foot').querySelector('dialog').showModal()">
        Keluar <x-icon name="logout" />
      </button>

      <dialog class="confirm-dialog" aria-labelledby="logout-title" aria-describedby="logout-desc"
              onclick="if (event.target === this) this.close()">
        <form method="post" action="{{ route('logout') }}">
          @csrf
          <div class="confirm-body">
            <h2 id="logout-title">Keluar dari akun?</h2>
            <p id="logout-desc">Apakah Anda yakin ingin keluar?</p>
            <div class="confirm-actions">
              <button type="button" class="btn btn-secondary" onclick="this.closest('dialog').close()">Batal</button>
              <button type="submit" class="btn confirm-yes">Ya, keluar</button>
            </div>
          </div>
        </form>
      </dialog>    <div class="side-foot">
    </div>
  </aside>  
  <div style="min-width:0">
    <main class="main"><x-flash in-app />@yield('content')</main>
  </div>
</div>
@endsection
