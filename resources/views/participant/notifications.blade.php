@extends('layouts.participant')

@section('title', 'Notifikasi')

@section('content')
<div class="ph">
  <div>
    <span class="eyebrow">Notifikasi</span>
    <h1>Kabar untukmu</h1>
    <p>Pembaruan pendaftaran, karya, dan catatan dari panitia.</p>
  </div>
  @if ($notifications->contains('dibaca', 0))
    <form method="post" action="{{ route('notifications.read') }}">@csrf<x-button type="submit" variant="secondary" small>Tandai semua dibaca</x-button></form>
  @endif
</div>

<section class="panel" aria-label="Daftar notifikasi">
  <div class="panel-b" style="padding-top:6px;padding-bottom:6px">
    @forelse ($notifications as $notification)
      <div class="notif">
        <div class="ni" style="background:{{ $notification->dibaca ? 'var(--cream)' : '#FEF6D0' }}"><x-icon name="bell" /></div>
        <div>
          <p>{{ $notification->pesan }}@unless ($notification->dibaca) <span class="badge b-soon" style="margin-left:6px">Baru</span>@endunless</p>
          <time datetime="{{ $notification->waktu->toIso8601String() }}">{{ $notification->waktu->translatedFormat('d M Y, H:i') }}</time>
        </div>
      </div>
    @empty
      <x-empty-state title="Belum ada notifikasi" text="Kabar dari panitia akan muncul di sini." />
    @endforelse
  </div>
</section>
@endsection
