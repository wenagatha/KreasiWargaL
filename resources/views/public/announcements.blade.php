@extends($authUser ? 'layouts.participant' : 'layouts.public')

@section('title', 'Pengumuman')

@section('content')
@unless ($authUser)<div class="wrap page-pad" style="padding-bottom:40px">@endunless
<div class="ph">
  <div>
    <span class="eyebrow">Pengumuman</span>
    <h1>Kabar dari panitia</h1>
    <p>Jadwal, hasil lomba, dan informasi penting untuk warga.</p>
  </div>
  <div class="chips" role="group" aria-label="Saring pengumuman">
    <a class="chip" href="{{ route('announcements.index') }}" @if (! $category) aria-current="true" @endif>Semua</a>
    @foreach ($categories as $key => $label)
      <a class="chip" href="{{ route('announcements.index', ['kategori' => $key]) }}" @if ($category === $key) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
  </div>
</div>

<section class="panel" aria-label="Daftar pengumuman">
  @if (! $ready)
    <div class="panel-b"><x-empty-state title="Pengumuman belum aktif" text="Panitia perlu menjalankan migrasi pengumuman terlebih dahulu." /></div>
  @elseif ($announcements->isEmpty())
    <div class="panel-b"><x-empty-state title="Belum ada pengumuman" text="Pengumuman dari panitia akan muncul di sini." /></div>
  @else
    @foreach ($announcements as $item)
      <article @class(['ann', 'pinned' => $item->disematkan])>
        <div class="date" aria-hidden="true"><small>{{ $item->tanggal->translatedFormat('M') }}</small><b>{{ $item->tanggal->format('d') }}</b></div>
        <div>
          @if ($item->disematkan)<span class="badge b-soon" style="margin-bottom:8px">Disematkan</span>@endif
          <h3>{{ $item->judul }}</h3>
          <p style="white-space:pre-line">{{ $item->isi }}</p>
          <div class="m">
            <span @class(['badge', 'b-ok' => $item->kategori === 'hasil', 'b-review' => $item->kategori === 'jadwal', 'b-draft' => $item->kategori === 'umum'])>{{ $categories[$item->kategori] ?? 'Umum' }}</span>
            @if ($item->lomba)<span>{{ $item->lomba }}</span>@endif
            <span>{{ $item->penulis ?: 'Panitia' }} · <time datetime="{{ $item->tanggal->toDateString() }}">{{ $item->tanggal->translatedFormat('j F Y') }}</time></span>
          </div>
        </div>
      </article>
    @endforeach
  @endif
</section>
@if ($ready){{ $announcements->links('partials.pagination') }}@endif
@unless ($authUser)</div>@endunless
@endsection
