@extends('layouts.admin')

@section('title', 'Pengumuman')

@section('content')
<x-page-header eyebrow="Pengumuman" title="Kelola pengumuman" text="Pengumuman tampil di beranda dan halaman Pengumuman. Pengumuman baru juga dikirim sebagai notifikasi ke peserta." />

@unless ($ready)
  <div class="callout warn"><x-icon name="alert" /><div><b>Fitur belum aktif</b>Jalankan <code>php artisan migrate --path=database/migrations/2026_12_11_000000_add_galeri_dan_pengumuman.php</code>, atau impor <code>php/migrations/01_galeri_pengumuman.sql</code> lewat phpMyAdmin.</div></div>
@else
  <form class="panel" method="post" action="{{ $editing ? route('admin.announcements.update', $editing->id) : route('admin.announcements.store') }}" aria-labelledby="form-h">
    @csrf
    <div class="panel-h"><h2 id="form-h">{{ $editing ? 'Ubah pengumuman' : 'Pengumuman baru' }}</h2>@if ($editing)<a href="{{ route('admin.announcements') }}">Batal ubah</a>@endif</div>
    <div class="panel-b form-grid">
      <x-field name="judul" label="Judul" :value="$editing->judul ?? null" required class="full" />
      <x-field name="isi" type="textarea" rows="5" label="Isi pengumuman" :value="$editing->isi ?? null" required class="full" />
      <x-field name="kategori" type="select" label="Kategori" required>
        @foreach ($categories as $key => $label)
          <option value="{{ $key }}" @selected(old('kategori', $editing->kategori ?? 'umum') === $key)>{{ $label }}</option>
        @endforeach
      </x-field>
      <x-field name="lomba_id" type="select" label="Terkait lomba (opsional)" hint="Jika dipilih, hanya pendaftar lomba itu yang dinotifikasi.">
        <option value="">Semua peserta</option>
        @foreach ($competitions as $competition)
          <option value="{{ $competition->id }}" @selected((string) old('lomba_id', $editing->lomba_id ?? '') === (string) $competition->id)>{{ $competition->nama }}</option>
        @endforeach
      </x-field>
      <label class="check"><input type="checkbox" name="disematkan" value="1" @checked(old('disematkan', $editing->disematkan ?? false))><span>Sematkan di bagian atas</span></label>
      <label class="check"><input type="checkbox" name="dipublikasi" value="1" @checked(old('dipublikasi', $editing->dipublikasi ?? true))><span>Publikasikan sekarang</span></label>
    </div>
    <div class="panel-f"><x-button type="submit" small>{{ $editing ? 'Simpan perubahan' : 'Terbitkan' }}</x-button></div>
  </form>

  <section class="panel" aria-labelledby="list-h">
    <div class="panel-h"><h2 id="list-h">Semua pengumuman</h2><span class="hint">{{ $items->count() }} data</span></div>
    @if ($items->isEmpty())
      <div class="panel-b"><x-empty-state title="Belum ada pengumuman" text="Tulis pengumuman pertama lewat formulir di atas." /></div>
    @else
      <div class="table-wrap">
        <table>
          <thead><tr><th scope="col">Judul</th><th scope="col">Kategori</th><th scope="col">Tanggal</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
          <tbody>
            @foreach ($items as $item)
              <tr>
                <td><div class="t">{{ $item->judul }}</div><div class="s">{{ $item->lomba ?: 'Semua peserta' }}</div></td>
                <td>{{ $categories[$item->kategori] ?? 'Umum' }}</td>
                <td>{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                <td>@if ($item->dipublikasi)<span class="badge b-ok">Terbit</span>@else<span class="badge b-draft">Draf</span>@endif @if ($item->disematkan)<span class="badge b-soon">Disematkan</span>@endif</td>
                <td>
                  <div class="file-links">
                    <x-button :href="route('admin.announcements.edit', $item->id)" variant="secondary" small>Ubah</x-button>
                    <form method="post" action="{{ route('admin.announcements.delete', $item->id) }}" data-confirm="Hapus pengumuman ini?">@csrf<x-button type="submit" variant="danger" small>Hapus</x-button></form>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </section>
@endunless
@endsection
