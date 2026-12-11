@extends('layouts.admin')

@section('title', 'Tinjau pendaftaran')

@section('content')
@php($isImage = (bool) preg_match('/\.(jpe?g|png)$/i', (string) $entry->file_pdf))
<div class="ph">
  <div>
    <a href="{{ route('admin.dashboard') }}" class="muted" style="font-size:13px;font-weight:700">&larr; Kembali ke dashboard</a>
    <h1 style="margin-top:8px">{{ $entry->nama_peserta }}</h1>
    <p>{{ $entry->lomba }}</p>
  </div>
  <x-status-badge :status="$entry->status" :has-work="filled($entry->judul)" />
</div>

<div class="cols">
  <div class="col-stack">
    <section class="panel" aria-labelledby="det-h">
      <div class="panel-h"><h2 id="det-h">Data pendaftaran</h2></div>
      <div class="panel-b">
        <dl class="dl">
          <dt>Tipe</dt><dd>{{ $entry->tipe_tim }}</dd>
          @if ($entry->anggota2)<dt>Anggota 2</dt><dd>{{ $entry->anggota2 }}</dd>@endif
          @if ($entry->anggota3)<dt>Anggota 3</dt><dd>{{ $entry->anggota3 }}</dd>@endif
          <dt>RT / RW</dt><dd>{{ $entry->asal }}</dd>
          <dt>Nomor identitas</dt><dd>{{ $entry->nomor_induk ?: '—' }}</dd>
          <dt>Email</dt><dd>{{ $entry->email }}</dd>
          <dt>WhatsApp</dt><dd>{{ $entry->whatsapp }}</dd>
          <dt>Didaftarkan</dt><dd>{{ \Illuminate\Support\Carbon::parse($entry->dibuat_pada)->translatedFormat('d M Y, H:i') }}</dd>
        </dl>
      </div>
    </section>

    <section class="panel" aria-labelledby="work-h">
      <div class="panel-h"><h2 id="work-h">Karya</h2></div>
      <div class="panel-b stack">
        @if ($entry->judul)
          <dl class="dl">
            <dt>Judul</dt><dd>{{ $entry->judul }}</dd>
            <dt>Dikirim</dt><dd>{{ $entry->dikirim_pada ? \Illuminate\Support\Carbon::parse($entry->dikirim_pada)->translatedFormat('d M Y, H:i') : '—' }}</dd>
          </dl>
          @if ($isImage)
            <a href="{{ route('files.download', [$entry->id, 'poster']) }}" target="_blank" rel="noopener"><img src="{{ route('files.download', [$entry->id, 'poster']) }}" alt="Poster {{ $entry->judul }}" style="max-width:320px;width:100%;border:2px solid var(--navy);border-radius:var(--r-md)"></a>
          @endif
        @else
          <p class="muted">Peserta belum mengunggah poster.</p>
        @endif
        <div class="file-links">
          @if ($entry->file_pdf)<x-button :href="route('files.download', [$entry->id, 'poster'])" variant="secondary" small target="_blank" rel="noopener"><x-icon name="eye" />Buka poster</x-button>@endif
          @if ($entry->file_pdf)
          @if ($entry->ai_status === 'menunggu')
              <p class="muted">Cek AI: sedang diproses…</p>
          @elseif ($entry->ai_status === 'selesai')
              <p class="muted">Cek AI: skor {{ number_format($entry->ai_skor, 2) }}
                @if ($entry->perlu_cek_ai) — <strong>perlu ditinjau panitia</strong>@endif
                @if ($entry->ai_jejak) (jejak metadata: {{ $entry->ai_jejak }})@endif</p>
          @else
              <p class="muted"><strong>Cek AI tidak otomatis ({{ $entry->ai_status }}) — periksa manual.</strong></p>
          @endif
          @endif
          @if ($entry->karya_file_kartu || $entry->file_kartu)<x-button :href="route('files.download', [$entry->id, 'kartu'])" variant="secondary" small target="_blank" rel="noopener"><x-icon name="file" />Bukti domisili / identitas</x-button>@endif
          @if ($entry->file_word)<x-button :href="route('files.download', [$entry->id, 'word'])" variant="secondary" small><x-icon name="download" />Naskah (arsip)</x-button>@endif
          @if ($entry->file_pernyataan)<x-button :href="route('files.download', [$entry->id, 'pernyataan'])" variant="secondary" small target="_blank" rel="noopener"><x-icon name="file" />Surat pernyataan (arsip)</x-button>@endif
        </div>
      </div>
    </section>
  </div>

  <form class="panel" method="post" action="{{ route('admin.review.update', $entry->id) }}" style="align-self:start" aria-labelledby="rv-h">
    @csrf
    <div class="panel-h"><h2 id="rv-h">Hasil tinjauan</h2></div>
    <div class="panel-b form-stack">
      <x-field name="status" type="select" label="Status" required>
        @foreach ($statusList as $status)
          <option value="{{ $status }}" @selected(old('status', $entry->status) === $status)>{{ $status }}</option>
        @endforeach
      </x-field>
      <x-field name="catatan" type="textarea" rows="4" label="Catatan untuk peserta" :value="$entry->catatan_admin" hint="Ditampilkan kepada peserta dan dikirim sebagai notifikasi. Maks. 255 karakter." />
    </div>
    <div class="panel-f"><x-button type="submit" small>Simpan &amp; kirim notifikasi</x-button></div>
  </form>
</div>
@endsection
