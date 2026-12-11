@extends('layouts.participant')

@section('title', 'Kompetisi Saya')

@section('content')
<div class="ph">
  <div>
    <span class="eyebrow">Kompetisi Saya</span>
    <h1>Lomba yang sedang kamu ikuti</h1>
    <p>Pantau tahapan tiap lomba, baca catatan panitia, dan cek aturan penggunaan AI sebelum mengirim karya.</p>
  </div>
  <div class="chips" role="group" aria-label="Saring kompetisi">
    @foreach (['semua' => 'Semua', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $key => $label)
      <a class="chip" href="{{ route('my-competitions', ['filter' => $key]) }}" @if ($filter === $key) aria-current="true" @endif>{{ $label }}<span class="n">{{ $counts[$key] }}</span></a>
    @endforeach
  </div>
</div>

@if ($registrations->isEmpty())
  <x-empty-state title="Tidak ada kompetisi di sini" text="Kamu belum mengikuti lomba pada kategori ini.">
    <x-button :href="route('competitions.index')" small>Jelajahi kompetisi</x-button>
  </x-empty-state>
@else
  <div class="mc-grid">
    @foreach ($registrations as $row)
      @php($c = $row->competition)
      <article class="mc">
        <div class="mc-top">
          <img src="{{ asset($c->cover) }}" alt="" width="72" height="92">
          <div>
            <x-status-badge :status="$row->status" :has-work="$row->has_work" />
            <h3 style="margin-top:8px">{{ $c->name }}</h3>
            <p class="sub">{{ $c->category }} · {{ $c->scope }}</p>
          </div>
        </div>
        <div class="mc-b">
          <x-progress :step="$row->step" />
          @if ($row->status === 'Perlu revisi' && filled($row->catatan_admin))
            <p class="mc-note"><b>Catatan panitia:</b> {{ $row->catatan_admin }}</p>
          @elseif ($row->status === 'Diverifikasi')
            <p style="font-size:13px;color:var(--navy-soft)">Poster “{{ $row->judul }}” sudah terverifikasi panitia.</p>
          @elseif ($row->has_work)
            <p style="font-size:13px;color:var(--navy-soft)">Poster “{{ $row->judul }}” sedang ditinjau panitia.</p>
          @else
            <p style="font-size:13px;color:var(--navy-soft)">Kamu sudah terdaftar. Unggah posternya sebelum tenggat.</p>
          @endif
          @if ($c->ai_policy_label)<span class="ai-rule"><x-icon name="shield" />{{ $c->ai_policy_label }}</span>@endif
          <div class="mc-f">
            <span>{{ $c->deadline ? 'Tenggat '.$c->deadline->translatedFormat('d M Y') : 'Tanpa tenggat' }}</span>
            @include('partials.registration-action', ['row' => $row])
          </div>
        </div>
      </article>
    @endforeach
  </div>
@endif

<section class="panel" aria-labelledby="upcoming">
  <div class="panel-h"><h2 id="upcoming">Lomba yang bisa kamu ikuti</h2><a href="{{ route('competitions.index') }}">Semua kompetisi</a></div>
  <div class="panel-b" style="padding-top:4px;padding-bottom:4px">
    @forelse ($available as $competition)
      <article class="active-comp">
        <img src="{{ asset($competition->cover) }}" alt="" width="62" height="78">
        <div class="info">
          <h3>{{ $competition->name }}</h3>
          <p class="sub">{{ $competition->category }}@if ($competition->deadline) · Tutup {{ $competition->deadline->translatedFormat('d M Y') }}@endif · {{ $competition->participants }} peserta</p>
          @if ($competition->ai_policy_label)<span class="ai-rule"><x-icon name="shield" />{{ $competition->ai_policy_label }}</span>@endif
        </div>
        <div class="act">
          <x-status-badge :open="true" />
          <x-button :href="route('registration.show', $competition->code)" small>Daftar</x-button>
        </div>
      </article>
    @empty
      <p class="muted" style="padding:14px 0">Belum ada lomba lain yang sedang dibuka.</p>
    @endforelse
  </div>
</section>
@endsection
