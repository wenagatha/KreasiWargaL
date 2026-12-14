@extends('layouts.auth')

@section('title', 'Daftar peserta')

@section('content')
<h1>Buat akun peserta</h1>
<p class="muted">Daftar untuk mengunggah satu karya lomba.</p>
<form method="post" action="{{ route('signup.submit') }}" class="form-stack">
  @csrf
  <x-field name="name" label="Nama" required autocomplete="name" />
  <x-field name="email" type="email" label="Email" required autocomplete="email" />
  <x-field name="password" type="password" label="Kata sandi" required autocomplete="new-password" />
  <x-field name="password_confirmation" type="password" label="Ulangi kata sandi" required autocomplete="new-password" />
  <x-button type="submit" class="btn-block">Buat akun <x-icon name="arrow" /></x-button>
</form>
<p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
