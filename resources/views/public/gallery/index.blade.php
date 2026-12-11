@extends('layouts.public')

@section('title', 'Galeri Karya')
@section('description', 'Dinding karya terbaik warga dari kompetisi KreasiWarga.')

@section('content')
<div class="wrap page-pad">
  <span class="eyebrow">Galeri warga</span>
  <h1>Dinding karya warga</h1>
  <p class="muted" style="max-width:560px">Karya yang sudah terverifikasi dan dipilih panitia, dibuat oleh tetangga-tetangga kita sendiri.</p>

  <div class="chips" role="group" aria-label="Saring berdasarkan kompetisi" style="margin:22px 0 34px">
    <a class="chip" href="{{ route('gallery.index') }}" @if (! $selected) aria-current="true" @endif>Semua</a>
    @foreach ($competitions as $competition)
      <a class="chip" href="{{ route('gallery.index', ['lomba' => $competition->code]) }}" @if ($selected && $selected->code === $competition->code) aria-current="true" @endif>{{ $competition->short_name }}</a>
    @endforeach
  </div>

  @if (! $ready)
    <x-empty-state title="Galeri belum aktif" text="Panitia perlu menjalankan migrasi galeri terlebih dahulu." />
  @elseif ($works->isEmpty())
    <x-empty-state title="Belum ada karya di galeri" text="Karya terverifikasi akan tampil di sini setelah dipilih panitia.">
      <x-button :href="route('competitions.index')" small>Ikut kompetisi</x-button>
    </x-empty-state>
  @else
    <div class="wall" style="padding:14px 0 20px">
      @foreach ($works as $i => $work)
        <x-artwork-card :work="$work" :tilt="$i" />
      @endforeach
    </div>
    {{ $works->links('partials.pagination') }}
  @endif
</div>
@endsection
