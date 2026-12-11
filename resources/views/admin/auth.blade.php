@extends('layouts.auth')

@section('title', $mode === 'signup' ? 'Buat akun panitia' : 'Masuk panitia')

@section('content')
@if ($mode === 'signup')
  <div>
    <span class="eyebrow">Panitia</span>
    <h1 style="margin-top:8px">Buat akun panitia</h1>
    <p class="muted" style="margin-top:8px">Akun panitia dipakai untuk meninjau dan memverifikasi karya peserta.</p>
  </div>
  <form method="post" action="{{ route('admin.signup.submit') }}" class="form-stack">
    @csrf
    <x-field name="nama" label="Nama" required autocomplete="name" />
    <x-field name="email" type="email" label="Email" required autocomplete="email" />
    <x-field name="password" type="password" label="Kata sandi" hint="Minimal 8 karakter." required autocomplete="new-password" />
    <x-button type="submit" class="btn-block">Buat akun panitia <x-icon name="arrow" /></x-button>
  </form>
  <p class="auth-switch">Sudah punya akun? <a href="{{ route('admin.login') }}">Masuk</a></p>
@else
  <div>
    <span class="eyebrow">Panitia</span>
    <h1 style="margin-top:8px">Masuk panitia</h1>
    <p class="muted" style="margin-top:8px">Tinjau pendaftaran, verifikasi karya, dan beri catatan revisi.</p>
  </div>
  <form method="post" action="{{ route('admin.login.submit') }}" class="form-stack">
    @csrf
    <x-field name="email" type="email" label="Email" required autocomplete="email" />
    <x-field name="password" type="password" label="Kata sandi" required autocomplete="current-password" />
    <x-button type="submit" class="btn-block">Masuk <x-icon name="arrow" /></x-button>
  </form>
  <p class="auth-switch">Belum punya akun panitia? <a href="{{ route('admin.signup') }}">Buat akun</a></p>
@endif
<p class="auth-switch"><a href="{{ route('home') }}">&larr; Kembali ke beranda</a></p>
@endsection
