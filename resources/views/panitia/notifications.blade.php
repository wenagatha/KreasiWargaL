@extends('layouts.panitia')

@section('title', 'Notifikasi')

@section('content')
<x-page-header eyebrow="Panitia" title="Notifikasi" text="Notifikasi seluruh peserta." />
<section class="panel"><div class="panel-b">
  @forelse ($notifications as $notification)<p><b>{{ $notification->user->name }}:</b> {{ $notification->pesan }}</p>@empty<p>Belum ada notifikasi.</p>@endforelse
</div></section>
{{ $notifications->links('partials.pagination') }}
@endsection
