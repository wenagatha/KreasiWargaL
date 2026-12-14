@extends('layouts.participant')

@section('title', 'Profil')

@section('content')
<x-page-header eyebrow="Peserta" title="Profil" text="Perbarui nama, email, dan foto." />
<section class="panel"><div class="panel-b">
  <form method="post" action="{{ route('participant.profile.update') }}" enctype="multipart/form-data" class="form-stack">
    @csrf
    <x-field name="name" label="Nama" required value="{{ $user->name }}" />
    <x-field name="email" type="email" label="Email" required value="{{ $user->email }}" />
    <x-field name="foto" type="file" label="Foto profil (JPG/PNG/WebP, maks 2 MB)" accept=".jpg,.jpeg,.png,.webp" />
    <x-button type="submit">Simpan profil</x-button>
  </form>
</div></section>
<section class="panel" style="margin-top:16px"><div class="panel-b">
  <h2>Ubah kata sandi</h2>
  <form method="post" action="{{ route('participant.password') }}" class="form-stack">
    @csrf
    <x-field name="password_lama" type="password" label="Kata sandi lama" required />
    <x-field name="password_baru" type="password" label="Kata sandi baru" required />
    <x-field name="password_baru_confirmation" type="password" label="Ulangi kata sandi baru" required />
    <x-button type="submit">Ubah kata sandi</x-button>
  </form>
</div></section>
<section class="panel" style="margin-top:16px"><div class="panel-b">
  <h2>Keluar dari akun</h2>
  <p class="muted" style="margin-bottom:16px">Keluar dari KreasiWarga pada perangkat ini.</p>
  <form method="post" action="{{ route('logout') }}">
    @csrf
    <x-button type="submit" variant="danger">Keluar <x-icon name="logout" /></x-button>
  </form>
</div></section>
@endsection
