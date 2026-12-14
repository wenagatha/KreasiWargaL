@extends('layouts.panitia')

@section('title', 'Riwayat')

@section('content')
<x-page-header eyebrow="Panitia" title="Riwayat aktivitas" text="Semua aktivitas aplikasi." />
<section class="panel"><div class="panel-b">
  @forelse ($history as $item)<p><b>{{ $item->user->name }}</b> — {{ $item->aksi }}: {{ $item->keterangan }}</p>@empty<p>Belum ada aktivitas.</p>@endforelse
</div></section>
{{ $history->links('partials.pagination') }}
@endsection
