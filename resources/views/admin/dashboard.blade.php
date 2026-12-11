@extends('layouts.admin')

@section('title', 'Dashboard panitia')

@section('content')
<x-page-header eyebrow="Dashboard panitia" title="Pendaftaran & karya" text="Pantau pendaftar, tinjau poster yang masuk, lalu verifikasi atau minta revisi." />

<section class="stats" aria-label="Ringkasan">
  <x-stat-card label="Total pendaftar" :value="(int) $totals->total" color="orange" />
  <x-stat-card label="Poster terkirim" :value="(int) $totals->submitted" color="blue" />
  <x-stat-card label="Perlu ditinjau" :value="(int) $totals->review" note="Status: karya terkirim" color="yellow" />
  <x-stat-card label="Terverifikasi" :value="(int) $totals->verified" color="green" />
</section>

<div class="cols">
  <section class="panel" aria-labelledby="comp-h">
    <div class="panel-h"><h2 id="comp-h">Per kompetisi</h2></div>
    <div class="panel-b bars">
      @php($max = max(1, (int) $competitionCounts->max('daftar')))
      @forelse ($competitionCounts as $row)
        <div>
          <div class="r"><span>{{ $row->nama }}</span><span class="muted">{{ $row->daftar }} daftar · {{ $row->karya }} karya</span></div>
          <div class="track"><i style="width:{{ round(($row->daftar / $max) * 100) }}%"></i></div>
        </div>
      @empty
        <p class="muted">Belum ada kompetisi.</p>
      @endforelse
    </div>
  </section>
  <section class="panel" aria-labelledby="st-h">
    <div class="panel-h"><h2 id="st-h">Per status</h2></div>
    <div class="panel-b stack">
      @forelse ($statusCounts as $row)
        <div style="display:flex;justify-content:space-between;align-items:center"><x-status-badge :status="$row->status" :has-work="false" /><b>{{ $row->total }}</b></div>
      @empty
        <p class="muted">Belum ada pendaftaran.</p>
      @endforelse
    </div>
  </section>
</div>

<section class="panel" aria-labelledby="list-h">
  <div class="panel-h"><h2 id="list-h">Daftar pendaftaran</h2><span class="hint">{{ $registrations->count() }} data</span></div>
  <form class="filter-bar" method="get" action="{{ route('admin.dashboard') }}">
    <div class="grow"><label class="f" for="fq">Cari</label><input id="fq" class="input" type="search" name="q" value="{{ $search }}" placeholder="Nama peserta, RT/RW, atau judul"></div>
    <div><label class="f" for="fl">Kompetisi</label>
      <select id="fl" class="input" name="lomba"><option value="0">Semua</option>@foreach ($competitions as $competition)<option value="{{ $competition->id }}" @selected($selectedCompetition === (int) $competition->id)>{{ $competition->nama }}</option>@endforeach</select>
    </div>
    <div><label class="f" for="fs">Status</label>
      <select id="fs" class="input" name="status"><option value="">Semua</option>@foreach ($statusList as $status)<option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>@endforeach</select>
    </div>
    <x-button type="submit" small>Terapkan</x-button>
  </form>
  @if ($registrations->isEmpty())
    <div class="panel-b"><x-empty-state title="Tidak ada data" text="Belum ada pendaftaran yang cocok dengan filter." /></div>
  @else
    <div class="table-wrap">
      <table>
        <thead><tr><th scope="col">Peserta</th><th scope="col">Kompetisi</th><th scope="col">Karya</th><th scope="col">Didaftarkan</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
        <tbody>
          @foreach ($registrations as $row)
            <tr>
              <td><div class="t">{{ $row->nama_peserta }}</div><div class="s">{{ $row->tipe_tim }} · {{ $row->asal }}</div></td>
              <td>{{ $row->lomba }}</td>
              <td>{{ $row->judul ?: '—' }}</td>
              <td>{{ \Illuminate\Support\Carbon::parse($row->dibuat_pada)->translatedFormat('d M Y') }}</td>
              <td><x-status-badge :status="$row->status" :has-work="filled($row->judul)" /></td>
              <td><x-button :href="route('admin.review', $row->id)" variant="secondary" small>Tinjau</x-button></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>
@endsection
