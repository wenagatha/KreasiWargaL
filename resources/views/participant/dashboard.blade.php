@extends('layouts.participant')

@section('title', 'Beranda peserta')

@section('content')
<section class="welcome">
  <div><span class="eyebrow">{{ now()->translatedFormat('l, j F Y') }}</span><h1>Halo, {{ $user->name }}!</h1><p>Kelola karya lomba dan pantau aktivitasmu.</p></div>
</section>

<section class="participant-competitions" aria-labelledby="competitions-title">
  <div class="shead">
    <div>
      <span class="eyebrow">Sedang berlangsung</span>
      <h2 id="competitions-title">Kompetisi pilihan</h2>
      <p>Lomba yang sedang membuka pendaftaran dan yang akan segera dimulai.</p>
    </div>
    @if (count($competitions) > 1)
      <x-button variant="secondary">Semua kompetisi <x-icon name="arrow" /></x-button>
    @endif
  </div>
  <div class="participant-comp-grid">
    @foreach ($competitions as $competition)
      @if ($competition['is_open'])
        <a href="{{ route('lomba.register', $competition['slug']) }}" class="comp comp-featured is-open" aria-label="Daftar lomba {{ $competition['nama'] }}">
      @else
        <div class="comp comp-featured">
      @endif
        <div class="cover">
          <img src="{{ asset($competition['gambar']) }}" width="768" height="1024" alt="Ilustrasi poster lomba {{ $competition['nama'] }}" loading="lazy">
          <span class="badge {{ $competition['status_class'] }}">{{ $competition['status'] }}</span>
        </div>
        <div class="body">
          <div class="meta">
            <span><x-icon name="cal" />{{ $competition['date_label'] }}</span>
            @if ($competition['show_scope'])
              <span><x-icon name="pin" />{{ $competition['lingkup'] }}</span>
            @else
              <span><x-icon name="users" />{{ $competition['peserta'] }} peserta</span>
            @endif
          </div>
          <span class="cat">{{ $competition['kategori'] }}</span>
          <h3>{{ $competition['nama'] }}</h3>
          <p>{{ $competition['deskripsi'] }}</p>
          @if ($competition['is_open'])
            <span class="comp-action">Ikuti lomba <x-icon name="arrow" /></span>
          @endif
        </div>
      @if ($competition['is_open'])
        </a>
      @else
        </div>
      @endif
    @endforeach
    @if ($upcomingCompetition)
      <div class="comp comp-upcoming">
        <div class="body">
          <span class="eyebrow">UPCOMING</span>
          <div class="meta">
            <span><x-icon name="cal" />{{ $upcomingCompetition['date_label'] }}</span>
            <span><x-icon name="pin" />{{ $upcomingCompetition['lingkup'] }}</span>
          </div>
          <span class="cat">{{ $upcomingCompetition['kategori'] }}</span>
          <h3>{{ $upcomingCompetition['nama'] }}</h3>
          <p>{{ $upcomingCompetition['deskripsi'] }}</p>
        </div>
        <div class="cover">
          <img src="{{ asset($upcomingCompetition['gambar']) }}" width="768" height="1024" alt="Ilustrasi poster lomba {{ $upcomingCompetition['nama'] }}" loading="lazy">
        </div>
      </div>
    @endif
  </div>
</section>

<div class="cols">
  <section class="panel"><div class="panel-h"><h2>Notifikasi terbaru</h2><a href="{{ route('participant.notifications') }}">Lihat semua</a></div><div class="panel-b">
    @forelse ($notifications as $notification)<p>{{ $notification->pesan }} <small>{{ $notification->created_at->diffForHumans() }}</small></p>@empty<p class="muted">Belum ada notifikasi.</p>@endforelse
  </div></section>
  <section class="panel"><div class="panel-h"><h2>Riwayat terbaru</h2><a href="{{ route('participant.history') }}">Lihat semua</a></div><div class="panel-b">
    @forelse ($history as $item)<p>{{ $item->aksi }} — {{ $item->keterangan }}</p>@empty<p class="muted">Belum ada aktivitas.</p>@endforelse
  </div></section>
</div>
@endsection
