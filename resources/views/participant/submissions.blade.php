@extends('layouts.participant')

@section('title', 'Riwayat Karya')

@section('content')
<div class="ph">
  <div>
    <span class="eyebrow">Riwayat Karya</span>
    <h1>Semua karya yang pernah kamu kirim</h1>
    <p>Status verifikasi dan catatan panitia untuk setiap karya.</p>
  </div>
  <div class="chips" role="group" aria-label="Saring karya">
    @foreach (['semua' => 'Semua', 'revisi' => 'Perlu revisi', 'ditinjau' => 'Ditinjau', 'diverifikasi' => 'Terverifikasi'] as $key => $label)
      <a class="chip" href="{{ route('submissions', ['filter' => $key]) }}" @if ($filter === $key) aria-current="true" @endif>{{ $label }}<span class="n">{{ $counts[$key] }}</span></a>
    @endforeach
  </div>
</div>

<section class="panel" aria-label="Daftar karya">
  @if ($works->isEmpty())
    <div class="panel-b">
      <x-empty-state title="Belum ada karya" text="Poster yang sudah kamu kirim akan muncul di sini.">
        <x-button :href="route('submit.choose')" small>Kirim karya</x-button>
      </x-empty-state>
    </div>
  @else
    <div class="table-wrap">
      <table>
        <thead><tr><th scope="col">Karya</th><th scope="col">Kompetisi</th><th scope="col">Dikirim</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
        <tbody>
          @foreach ($works as $row)
            <tr>
              <td>
                <div class="cell">
                  @if ($row->poster_is_image)
                    <img class="thumb" src="{{ route('files.download', [$row->id, 'poster']) }}" alt="" loading="lazy">
                  @else
                    <span class="thumb pdf-ph" style="font-size:11px">PDF</span>
                  @endif
                  <div><div class="t">{{ $row->judul }}</div><div class="s">{{ $row->poster_is_image ? 'Gambar' : 'Dokumen PDF' }}</div></div>
                </div>
              </td>
              <td>{{ $row->competition->short_name }}</td>
              <td>{{ $row->sent_at?->translatedFormat('d M Y') ?? '—' }}</td>
              <td><x-status-badge :status="$row->status" />@if (! empty($row->tampil_galeri))<span class="badge b-soon" style="margin-left:6px">{{ $row->peringkat ?: 'Di galeri' }}</span>@endif</td>
              <td>
                <div class="file-links">
                  <x-button :href="route('files.download', [$row->id, 'poster'])" variant="secondary" small target="_blank" rel="noopener">Lihat poster</x-button>
                  @if ($row->status === 'Perlu revisi')<x-button :href="route('work.show', $row->competition->code)" small>Kirim revisi</x-button>@endif
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>

@foreach ($revisionNotes as $row)
  <section class="panel" aria-labelledby="rev-{{ $row->id }}">
    <div class="panel-h"><h2 id="rev-{{ $row->id }}">Catatan panitia · {{ $row->judul }}</h2><x-status-badge status="Perlu revisi" /></div>
    <div class="panel-b">
      <div class="notif">
        <div class="ni" style="background:#FDE7E7"><x-icon name="refresh" style="color:#A23B3B" /></div>
        <div><p>{{ $row->catatan_admin }}</p><time>{{ $row->competition->name }}</time></div>
      </div>
    </div>
  </section>
@endforeach
@endsection
