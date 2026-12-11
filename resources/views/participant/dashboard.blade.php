@extends('layouts.participant')

@section('title', 'Ringkasan')

@section('content')
@php($first = $revisions->first() ?? $withoutWork->first())
<section class="welcome" aria-labelledby="hi">
  <svg class="doodle" width="46" height="46" style="left:46%;top:18px;color:var(--orange)" aria-hidden="true"><use href="#i-spark"/></svg>
  <div>
    <span class="eyebrow">{{ now()->translatedFormat('l, j F Y') }}</span>
    @if ($revisions->isNotEmpty())
      <h1 id="hi" style="margin-top:8px">Halo, {{ $user->nama_depan }}! Ada <span class="squiggle">{{ $revisions->count() }} karya<svg style="color:var(--orange)"><use href="#i-squiggle"/></svg></span> yang perlu revisi.</h1>
      <p>Panitia memberi catatan untuk poster “{{ $revisions->first()->competition->short_name }}”. Perbaiki lalu kirim ulang agar bisa diverifikasi.</p>
      <div class="cta">
        <x-button :href="route('work.show', $first->competition->code)" small>Kirim revisi sekarang <x-icon name="arrow" /></x-button>
        <x-button :href="route('my-competitions')" variant="secondary" small>Kompetisi saya</x-button>
      </div>
    @elseif ($withoutWork->isNotEmpty())
      <h1 id="hi" style="margin-top:8px">Halo, {{ $user->nama_depan }}! <span class="squiggle">{{ $withoutWork->count() }} pendaftaran<svg style="color:var(--orange)"><use href="#i-squiggle"/></svg></span> belum ada posternya.</h1>
      <p>Unggah poster “{{ $first->competition->short_name }}” sebelum tenggat agar karyamu bisa ditinjau panitia.</p>
      <div class="cta">
        <x-button :href="route('work.show', $first->competition->code)" small>Unggah poster <x-icon name="arrow" /></x-button>
        <x-button :href="route('my-competitions')" variant="secondary" small>Kompetisi saya</x-button>
      </div>
    @elseif ($stats['joined'] === 0)
      <h1 id="hi" style="margin-top:8px">Halo, {{ $user->nama_depan }}! Siap ikut <span class="squiggle">lomba pertamamu<svg style="color:var(--orange)"><use href="#i-squiggle"/></svg></span>?</h1>
      <p>Pilih kompetisi yang sedang dibuka, daftar, lalu unggah posternya.</p>
      <div class="cta">
        <x-button :href="route('competitions.index')" small>Jelajahi kompetisi <x-icon name="arrow" /></x-button>
      </div>
    @else
      <h1 id="hi" style="margin-top:8px">Halo, {{ $user->nama_depan }}! Semua karyamu <span class="squiggle">sudah terkirim<svg style="color:var(--orange)"><use href="#i-squiggle"/></svg></span>.</h1>
      <p>Pantau status verifikasinya di sini, atau lihat kompetisi lain yang bisa kamu ikuti.</p>
      <div class="cta">
        <x-button :href="route('submissions')" small>Riwayat karya <x-icon name="arrow" /></x-button>
        <x-button :href="route('competitions.index')" variant="secondary" small>Kompetisi lain</x-button>
      </div>
    @endif
  </div>
  <img src="{{ asset('images/kreasiwarga/welcome.jpg') }}" alt="" width="700" height="382">
</section>

<section class="stats" aria-label="Statistik peserta">
  <x-stat-card label="Kompetisi diikuti" :value="$stats['joined']" :note="$stats['active'].' aktif'" color="orange" />
  <x-stat-card label="Poster terkirim" :value="$stats['submitted']" :note="($stats['joined'] - $stats['submitted']).' belum diunggah'" color="blue" />
  <x-stat-card label="Terverifikasi" :value="$stats['verified']" note="Lolos tinjauan panitia" color="green" />
  <x-stat-card label="Perlu revisi" :value="$stats['revisions']" note="Menunggu perbaikanmu" color="yellow" />
</section>

<div class="cols">
  <div class="col-stack">
    <section class="panel" aria-labelledby="ac">
      <div class="panel-h"><h2 id="ac">Kompetisi saya</h2><a href="{{ route('my-competitions') }}">Lihat semua</a></div>
      <div class="panel-b" style="padding-top:4px;padding-bottom:4px">
        @forelse ($registrations->take(3) as $row)
          <article class="active-comp">
            <img src="{{ asset($row->competition->cover) }}" alt="" width="62" height="78">
            <div class="info">
              <h3>{{ $row->competition->name }}</h3>
              <p class="sub">{{ $row->competition->category }}@if ($row->competition->deadline) · Tutup {{ $row->competition->deadline->translatedFormat('d M Y') }}@endif</p>
              <x-progress :step="$row->step" />
            </div>
            <div class="act">
              <x-status-badge :status="$row->status" :has-work="$row->has_work" />
              @include('partials.registration-action', ['row' => $row])
            </div>
          </article>
        @empty
          <x-empty-state title="Belum ikut kompetisi" text="Pilih lomba yang sedang dibuka lalu daftar.">
            <x-button :href="route('competitions.index')" small>Jelajahi kompetisi</x-button>
          </x-empty-state>
        @endforelse
      </div>
    </section>

    <section class="panel" aria-labelledby="sub">
      <div class="panel-h"><h2 id="sub">Status karya terakhir</h2><a href="{{ route('submissions') }}">Riwayat lengkap</a></div>
      @php($works = $registrations->where('has_work', true)->take(5))
      @if ($works->isEmpty())
        <div class="panel-b"><x-empty-state title="Belum ada poster" text="Poster yang kamu unggah akan muncul di sini." /></div>
      @else
        <div class="table-wrap">
          <table>
            <thead><tr><th scope="col">Karya</th><th scope="col">Kompetisi</th><th scope="col">Dikirim</th><th scope="col">Status</th></tr></thead>
            <tbody>
              @foreach ($works as $row)
                <tr>
                  <td><div class="t">{{ $row->judul }}</div></td>
                  <td>{{ $row->competition->short_name }}</td>
                  <td>{{ $row->sent_at?->translatedFormat('d M Y') ?? '—' }}</td>
                  <td><x-status-badge :status="$row->status" /></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>
  </div>

  <div class="col-stack">
    @if ($deadline)
      <section class="deadline" aria-labelledby="dl">
        <span class="eyebrow">Tenggat terdekat</span>
        <h3 id="dl">{{ $deadline->status === 'Perlu revisi' ? 'Batas kirim revisi' : 'Batas unggah poster' }} {{ $deadline->competition->short_name }}</h3>
        <div class="count-row" role="group" aria-label="Sisa waktu {{ $remaining['days'] }} hari {{ $remaining['hours'] }} jam {{ $remaining['minutes'] }} menit">
          <div><b>{{ str_pad($remaining['days'], 2, '0', STR_PAD_LEFT) }}</b><small>hari</small></div>
          <div><b>{{ str_pad($remaining['hours'], 2, '0', STR_PAD_LEFT) }}</b><small>jam</small></div>
          <div><b>{{ str_pad($remaining['minutes'], 2, '0', STR_PAD_LEFT) }}</b><small>menit</small></div>
        </div>
      </section>
    @endif

    <section class="panel" aria-labelledby="nt">
      <div class="panel-h">
        <h2 id="nt">Notifikasi terbaru</h2>
        <a href="{{ route('account.notifications') }}">Lihat semua</a>
      </div>
      <div class="panel-b" style="padding-top:6px;padding-bottom:6px">
        @forelse ($notifications as $notification)
          <div class="notif">
            <div class="ni" style="background:{{ $notification->dibaca ? 'var(--cream)' : '#FEF6D0' }}"><x-icon name="bell" /></div>
            <div><p>{{ $notification->pesan }}</p><time>{{ \Illuminate\Support\Carbon::parse($notification->dibuat_pada)->diffForHumans() }}</time></div>
          </div>
        @empty
          <p class="muted" style="padding:12px 0">Belum ada notifikasi.</p>
        @endforelse
      </div>
    </section>
  </div>
</div>
@endsection
