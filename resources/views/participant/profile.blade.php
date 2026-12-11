@extends('layouts.participant')

@section('title', 'Profil')

@section('content')
@php
    $fullName = trim($profile->nama_depan.' '.($profile->nama_belakang ?? ''));
    $initials = collect(preg_split('/\s+/', $fullName))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    $dob = $profile->tanggal_lahir ? \Illuminate\Support\Carbon::parse($profile->tanggal_lahir)->format('Y-m-d') : '';
    $joined = $profile->dibuat_pada ? \Illuminate\Support\Carbon::parse($profile->dibuat_pada)->translatedFormat('F Y') : null;
@endphp
<x-page-header eyebrow="Profil" title="Data diri & pengaturan" text="Pastikan datamu benar — data ini dipakai untuk mengisi formulir pendaftaran lomba." />

<div class="prof">
  <section class="panel prof-card" aria-label="Kartu profil">
    <div class="avatar lg" aria-hidden="true">{{ $initials }}</div>
    <h2>{{ $fullName }}</h2>
    <p class="hint">{{ $profile->email }}@if ($joined) · bergabung {{ $joined }}@endif</p>
    <div class="mini"><div><strong>{{ $stats['competitions'] }}</strong>lomba</div><div><strong>{{ $stats['works'] }}</strong>karya</div><div><strong>{{ $stats['verified'] }}</strong>terverifikasi</div></div>
  </section>

  <div class="col-stack">
    <form class="panel" method="post" action="{{ route('profile.update') }}" aria-labelledby="pd-h">
      @csrf
      <div class="panel-h"><h2 id="pd-h">Data diri</h2></div>
      <div class="panel-b form-grid">
        <x-field name="nama" label="Nama lengkap" :value="$fullName" required autocomplete="name" />
        <div><label class="f" for="p-email">Email</label><input id="p-email" class="input" type="email" value="{{ $profile->email }}" readonly><p class="hint">Email dipakai untuk masuk dan tidak bisa diubah.</p></div>
        <x-field name="telepon" type="tel" label="No. WhatsApp" :value="$profile->telepon" hint="Contoh: 081234567890" required autocomplete="tel" />
        <x-field name="tgl" type="date" label="Tanggal lahir" :value="$dob" required />
        <x-field name="gender" type="select" label="Jenis kelamin" required>
          @foreach (['Laki-laki', 'Perempuan'] as $gender)
            <option value="{{ $gender }}" @selected(old('gender', $profile->gender) === $gender)>{{ $gender }}</option>
          @endforeach
        </x-field>
        <x-field name="tempat" label="Tempat lahir" :value="$profile->tempat_lahir" />
        <x-field name="alamat" type="textarea" rows="2" label="Alamat" :value="$profile->alamat" class="full" />
      </div>
      <div class="panel-f"><x-button type="submit" small>Simpan perubahan</x-button></div>
    </form>

    <form class="panel" method="post" action="{{ route('profile.password') }}" aria-labelledby="sec-h">
      @csrf
      <div class="panel-h"><h2 id="sec-h">Keamanan</h2></div>
      <div class="panel-b form-grid">
        <x-field name="password_lama" type="password" label="Kata sandi saat ini" required autocomplete="current-password" class="full" />
        <x-field name="password_baru" type="password" label="Kata sandi baru" hint="Minimal 8 karakter." required autocomplete="new-password" />
        <x-field name="password_baru_confirmation" type="password" label="Ulangi kata sandi baru" required autocomplete="new-password" />
      </div>
      <div class="panel-f"><x-button type="submit" variant="secondary" small>Ubah kata sandi</x-button></div>
    </form>
  </div>
</div>
@endsection
