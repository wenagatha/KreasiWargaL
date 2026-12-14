@extends('layouts.participant')

@section('title', 'Riwayat')

@section('content')
<x-page-header eyebrow="Peserta" title="Riwayat aktivitas" text="Aktivitas akun dan karya." />
<section class="panel"><div class="panel-b">
  @forelse ($history as $item)<article><h3>{{ $item->aksi }}</h3><p>{{ $item->keterangan }}</p><small>{{ $item->created_at->diffForHumans() }}</small></article>@empty<p>Belum ada aktivitas.</p>@endforelse
</div></section>
{{ $history->links('partials.pagination') }}
@endsection
