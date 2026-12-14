@extends('layouts.participant')

@section('title', 'Notifikasi')

@section('content')
<x-page-header eyebrow="Peserta" title="Notifikasi" text="Pembaruan dari panitia." />
<form method="post" action="{{ route('participant.notifications.read') }}">@csrf<x-button type="submit" small>Tandai semua dibaca</x-button></form>
<section class="panel" style="margin-top:16px"><div class="panel-b">
  @forelse ($notifications as $notification)<article><p>{{ $notification->pesan }}</p><small>{{ $notification->created_at->diffForHumans() }}</small></article>@empty<p>Belum ada notifikasi.</p>@endforelse
</div></section>
{{ $notifications->links('partials.pagination') }}
@endsection
