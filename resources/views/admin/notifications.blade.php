@extends('layouts.admin')

@section('title', 'Aktivitas')

@section('content')
<x-page-header eyebrow="Aktivitas" title="Pendaftaran terbaru" text="100 pendaftaran terakhir beserta status karyanya." />

<section class="panel" aria-label="Aktivitas pendaftaran">
  <div class="panel-b" style="padding-top:6px;padding-bottom:6px">
    @forelse ($events as $event)
      <div class="notif">
        <div class="ni" style="background:{{ $event->judul ? '#E3EEFD' : 'var(--cream)' }}"><x-icon name="{{ $event->judul ? 'upload' : 'user' }}" /></div>
        <div style="flex:1">
          <p><b>{{ $event->nama_peserta }}</b> mendaftar di {{ $event->lomba }}@if ($event->judul), mengirim poster “{{ $event->judul }}”@endif.</p>
          <time>{{ \Illuminate\Support\Carbon::parse($event->dikirim_pada ?: $event->dibuat_pada)->translatedFormat('d M Y, H:i') }}</time>
        </div>
        <div style="display:flex;gap:8px;align-items:center">
          <x-status-badge :status="$event->status" :has-work="filled($event->judul)" />
          <x-button :href="route('admin.review', $event->id)" variant="secondary" small>Tinjau</x-button>
        </div>
      </div>
    @empty
      <x-empty-state title="Belum ada aktivitas" text="Pendaftaran baru akan muncul di sini." />
    @endforelse
  </div>
</section>
@endsection
