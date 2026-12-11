@extends('layouts.participant')

@section('title', 'Unggah poster')

@section('content')
@php
    $open = $registration->tahap === 'terbuka';
    $revision = $registration->status === 'Perlu revisi';
@endphp
<x-page-header eyebrow="Unggah poster" :title="$competition->name" :text="$competition->category.' · '.$competition->scope" />
@include('partials.wizard-steps', ['current' => $open ? 3 : 4])

@if ($revision && filled($registration->catatan_admin))
  <div class="callout warn"><x-icon name="refresh" /><div><b>Catatan revisi dari panitia</b>{{ $registration->catatan_admin }}</div></div>
@endif

@if (! $open)
  <div class="callout info"><x-icon name="eye" /><div><b>Poster sedang ditinjau panitia</b>Poster “{{ $registration->judul }}” sudah terkirim. Kamu bisa mengunggah ulang hanya jika panitia meminta revisi. <a href="{{ route('submissions') }}" style="text-decoration:underline">Lihat riwayat karya</a>.</div></div>
@else
  <form class="panel" method="post" action="{{ route('work.save', $competition->code) }}" enctype="multipart/form-data">
    @csrf
    <div class="panel-h"><h2>Poster karyamu</h2><a href="{{ route('registration.show', $competition->code) }}">Ubah data pendaftaran</a></div>
    <div class="panel-b">
      <x-field name="judul" label="Judul karya" :value="$registration->judul ?? null" hint="Contoh: Tanam Satu, Rawat Semua" required />

      <div>
        <label class="f" for="poster">File poster <span aria-hidden="true" style="color:var(--orange-deep)">*</span></label>
        <label class="upload">
          <input id="poster" type="file" name="poster" accept=".jpg,.jpeg,.png,.pdf,image/png,image/jpeg,application/pdf">
          <span class="ui"><x-icon name="upload" /></span>
          <b>Tarik poster ke sini</b>
          <small>atau <u>pilih file</u> dari perangkat · JPG, PNG, PDF · maks. 10 MB</small>
          <span class="file-picked" data-file-label></span>
        </label>
        @error('poster')<p class="field-err">{{ $message }}</p>@enderror
        @if ($registration->file_pdf)
          <p class="hint">Poster saat ini sudah tersimpan. <a href="{{ route('files.download', [$registration->id, 'poster']) }}" target="_blank" rel="noopener" style="text-decoration:underline">Lihat</a>. Pilih file baru hanya jika ingin menggantinya.</p>
        @endif
      </div>

      <ul class="req" aria-label="Ketentuan file">
        <li><x-icon name="check" />Rasio A3 / A4 tegak</li>
        <li><x-icon name="check" />Resolusi min. 300 dpi</li>
        <li><x-icon name="check" />Tanpa nama/identitas di karya</li>
        <li><x-icon name="check" />Karya orisinal buatan sendiri</li>
      </ul>

      @if ($competition->ai_policy_label)
        <div class="callout {{ $competition->ai_policy === 'strict' ? 'warn' : 'info' }}"><x-icon name="shield" /><div><b>Kebijakan AI lomba ini</b>{{ $competition->ai_policy_label }}.</div></div>
      @endif

      <div>
        <label class="check"><input type="checkbox" name="setuju" value="1" @checked(old('setuju'))><span>Saya menyatakan karya ini orisinal, sesuai kebijakan AI lomba ini, belum pernah menang di lomba lain, bersedia menyerahkan file proses (sketsa/layer) jika diminta panitia, dan mengizinkan karya ini beserta nama dan RT/RW saya ditampilkan di galeri KreasiWarga jika dipilih panitia setelah terverifikasi.</span></label>
        @error('setuju')<p class="field-err">{{ $message }}</p>@enderror
      </div>
    </div>
    <div class="panel-f"><x-button type="submit" small>{{ $revision ? 'Kirim revisi' : 'Kirim poster' }} <x-icon name="arrow" /></x-button></div>
  </form>
@endif
@endsection
