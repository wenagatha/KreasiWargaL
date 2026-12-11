@extends('layouts.public')

@section('title', $work->judul)

@section('content')
<div class="wrap">
  <div class="detail">
    <div class="poster"><img src="{{ route('gallery.image', $work->id) }}" alt="Poster “{{ $work->judul }}” karya {{ $work->nama_peserta }}" style="aspect-ratio:auto"></div>
    <div>
      <a href="{{ route('gallery.index') }}" class="muted" style="font-size:13px;font-weight:700">&larr; Galeri karya</a>
      @if ($work->has_rank)<div style="margin-top:14px"><span class="badge b-soon">{{ $work->peringkat }}</span></div>@endif
      <h1>{{ $work->judul }}</h1>
      <div class="facts">
        <div class="fact"><small>Karya</small><b>{{ $work->nama_peserta }}{{ $work->tipe_tim === 'Kelompok' ? ' & tim' : '' }}</b></div>
        <div class="fact"><small>RT / RW</small><b>{{ $work->asal }}</b></div>
        <div class="fact"><small>Kompetisi</small><b>{{ $work->competition }}</b></div>
      </div>
      @if ($competition)
        <x-button :href="route('competitions.show', $competition->code)" variant="secondary">Lihat kompetisinya <x-icon name="arrow" /></x-button>
      @endif
    </div>
  </div>
</div>
@endsection
