@extends('layouts.participant')

@section('title', 'Daftar '.$competition->short_name)

@section('content')
@php
    $locked = $registration && ($registration->status !== 'Terdaftar' || $registration->karya_id);
    $fullName = trim($user->nama_depan.' '.($user->nama_belakang ?? ''));
    $team = old('tim', $registration ? strtolower($registration->tipe_tim) : 'individu');
@endphp
<x-page-header eyebrow="Pendaftaran" :title="$competition->name" :text="$competition->category.' · '.$competition->scope" />
@include('partials.wizard-steps', ['current' => 2])

@if (! $registration && ! $competition->open)
  <div class="callout bad"><x-icon name="alert" /><div><b>Pendaftaran sudah ditutup</b>Lomba ini tidak menerima pendaftaran baru. <a href="{{ route('competitions.index') }}" style="text-decoration:underline">Lihat kompetisi lain</a>.</div></div>
@else
  @if ($locked)
    <div class="callout info"><x-icon name="shield" /><div><b>Data pendaftaran terkunci</b>Poster sudah dikirim atau sedang ditinjau panitia, jadi data di bawah tidak bisa diubah lagi. <a href="{{ route('submissions') }}" style="text-decoration:underline">Lihat karya saya</a>.</div></div>
  @endif

  <form class="panel" method="post" action="{{ route('registration.save', $competition->code) }}" enctype="multipart/form-data">
    @csrf
    <div class="panel-h"><h2>Data peserta</h2><a href="{{ route('competitions.show', $competition->code) }}">Baca ketentuan</a></div>
    <div class="panel-b form-grid">
      <x-field name="tim" type="select" label="Tipe peserta" required :disabled="$locked">
        <option value="individu" @selected($team === 'individu')>Individu</option>
        <option value="kelompok" @selected($team === 'kelompok')>Kelompok (maksimal 3 orang)</option>
      </x-field>
      <x-field name="peserta" label="Nama peserta / ketua" :value="$registration->nama_peserta ?? $fullName" required :disabled="$locked" />
      <x-field name="anggota2" label="Anggota kedua (jika kelompok)" :value="$registration->anggota2 ?? null" :disabled="$locked" />
      <x-field name="anggota3" label="Anggota ketiga (jika kelompok)" :value="$registration->anggota3 ?? null" :disabled="$locked" />
      <x-field name="asal" label="RT / RW" :value="$registration->asal ?? null" hint="Contoh: RT 03 / RW 05" required :disabled="$locked" />
      <x-field name="nomor" label="NIK atau nomor identitas (opsional)" :value="$registration->nomor_induk ?? null" hint="Boleh dikosongkan. Hanya diisi jika panitia memintanya." :disabled="$locked" />
      <x-field name="email" type="email" label="Email" :value="$registration->email ?? $user->email" required :disabled="$locked" />
      <x-field name="wa" type="tel" label="No. WhatsApp" :value="$registration->whatsapp ?? $user->telepon" hint="Contoh: 081234567890" required :disabled="$locked" />
      <div class="full">
        <label class="f" for="kartu">Bukti domisili (opsional)</label>
        <label class="upload" style="padding:18px">
          <input id="kartu" type="file" name="kartu" accept=".pdf,.jpg,.jpeg,.png" @disabled($locked)>
          <span class="ui"><x-icon name="upload" /></span>
          <b>{{ $registration && $registration->file_kartu ? 'Ganti berkas' : 'Pilih berkas' }}</b>
          <small>JPG, PNG, atau PDF · maks. 10 MB</small>
          <span class="file-picked" data-file-label></span>
        </label>
        @error('kartu')<p class="field-err">{{ $message }}</p>@enderror
        @if ($registration && $registration->file_kartu)<p class="hint">Berkas sudah diunggah. <a href="{{ route('files.download', [$registration->id, 'kartu']) }}" target="_blank" rel="noopener" style="text-decoration:underline">Lihat berkas</a></p>@endif
      </div>
      <div class="full">
        <label class="check"><input type="checkbox" name="setuju" value="1" @checked(old('setuju', (bool) $registration)) @disabled($locked)><span>Saya menyatakan data di atas benar dan bersedia mengikuti ketentuan lomba ini.</span></label>
        @error('setuju')<p class="field-err">{{ $message }}</p>@enderror
      </div>
    </div>
    @unless ($locked)
      <div class="panel-f"><x-button type="submit" small>{{ $registration ? 'Simpan perubahan' : 'Daftar & lanjut unggah' }} <x-icon name="arrow" /></x-button></div>
    @endunless
  </form>

  @if ($registration && ! $locked)
    <form method="post" action="{{ route('registration.delete', $registration->id) }}" data-confirm="Hapus pendaftaran ini? Tindakan ini tidak bisa dibatalkan.">
      @csrf @method('DELETE')
      <x-button type="submit" variant="danger" small>Hapus pendaftaran</x-button>
    </form>
  @endif
@endif
@endsection
