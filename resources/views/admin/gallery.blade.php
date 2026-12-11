@extends('layouts.admin')

@section('title', 'Galeri Karya')

@section('content')
<x-page-header eyebrow="Galeri Karya" title="Pilih karya untuk galeri" text="Hanya poster gambar (JPG/PNG) yang sudah terverifikasi yang bisa ditampilkan. Nama peserta dan RT/RW ikut tampil publik, sesuai persetujuan saat unggah." />

@unless ($ready)
  <div class="callout warn"><x-icon name="alert" /><div><b>Fitur belum aktif</b>Jalankan <code>php artisan migrate --path=database/migrations/2026_12_11_000000_add_galeri_dan_pengumuman.php</code>, atau impor <code>php/migrations/01_galeri_pengumuman.sql</code> lewat phpMyAdmin.</div></div>
@else
  <section class="panel" aria-label="Karya terverifikasi">
    @if ($works->isEmpty())
      <div class="panel-b"><x-empty-state title="Belum ada karya yang memenuhi syarat" text="Verifikasi poster gambar peserta lebih dulu di halaman Dashboard."><x-button :href="route('admin.dashboard')" small>Ke dashboard</x-button></x-empty-state></div>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th scope="col">Karya</th><th scope="col">Peserta</th><th scope="col">Tampil di galeri</th><th scope="col">Label (mis. Juara 1)</th><th scope="col"><span class="sr-only">Simpan</span></th></tr></thead>
          <tbody>
            @foreach ($works as $work)
              <tr>
                <td><div class="cell"><img class="thumb" src="{{ route('files.download', [$work->pendaftaran_id, 'poster']) }}" alt="" loading="lazy"><div><div class="t">{{ $work->judul }}</div><div class="s">{{ $work->lomba }}</div></div></div></td>
                <td>{{ $work->nama_peserta }}<div class="s">{{ $work->asal }}</div></td>
                <td><form id="gal-{{ $work->id }}" method="post" action="{{ route('admin.gallery.update', $work->id) }}">@csrf</form>
                  <label class="check"><input type="checkbox" name="tampil" value="1" form="gal-{{ $work->id }}" @checked($work->tampil_galeri)><span>Tampilkan</span></label></td>
                <td><label class="sr-only" for="lbl-{{ $work->id }}">Label untuk {{ $work->judul }}</label><input id="lbl-{{ $work->id }}" class="input" name="peringkat" form="gal-{{ $work->id }}" maxlength="40" value="{{ $work->peringkat }}" placeholder="Opsional"></td>
                <td><x-button type="submit" small form="gal-{{ $work->id }}">Simpan</x-button></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endunless
@endsection
