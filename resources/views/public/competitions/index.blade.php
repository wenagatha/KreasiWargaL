@extends('layouts.public')

@section('title', 'Kompetisi')

@section('content')
<div class="wrap page-pad">
  <span class="eyebrow">Kompetisi</span>
  <h1>Semua kompetisi</h1>
  <p class="muted" style="max-width:560px">Pilih lomba yang cocok untukmu, baca ketentuannya, lalu daftar selagi pendaftaran masih dibuka.</p>

  <form class="search-row" method="get" action="{{ route('competitions.index') }}" role="search">
    <label for="cari" class="sr-only">Cari kompetisi</label>
    <input id="cari" name="q" class="input" type="search" placeholder="Cari nama atau kategori lomba…" value="{{ $search }}">
    <x-button type="submit" small>Cari</x-button>
    @if ($search !== '')<x-button :href="route('competitions.index')" variant="ghost" small>Hapus pencarian</x-button>@endif
  </form>

  @if ($competitions->isEmpty())
    <x-empty-state :title="$search !== '' ? 'Tidak ada hasil' : 'Belum ada kompetisi'" :text="$search !== '' ? 'Coba kata kunci lain.' : 'Panitia belum membuka lomba. Silakan cek lagi nanti.'" />
  @else
    <div class="comp-grid" style="padding-bottom:40px">
      @foreach ($competitions as $competition)
        <x-competition-card :competition="$competition" />
      @endforeach
    </div>
  @endif
</div>
@endsection
