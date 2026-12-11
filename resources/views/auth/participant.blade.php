@extends('layouts.auth')

@section('title', $mode === 'signup' ? 'Buat akun' : 'Masuk')

@section('content')
@if ($mode === 'signup')
  <div>
    <span class="eyebrow">Daftar gratis</span>
    <h1 style="margin-top:8px">Buat akun warga</h1>
    <p class="muted" style="margin-top:8px">Cukup sekali. Setelah itu kamu bisa ikut banyak lomba dan memantau statusnya.</p>
  </div>
  <form method="post" action="{{ route('signup.submit') }}" class="form-stack">
    @csrf
    <input type="hidden" name="next" value="{{ old('next', $next) }}">
    <div class="form-grid">
      <x-field name="first_name" label="Nama depan" required autocomplete="given-name" />
      <x-field name="last_name" label="Nama belakang" autocomplete="family-name" />
      <x-field name="email" type="email" label="Email" required autocomplete="email" class="full" />
      <x-field name="password" type="password" label="Kata sandi" hint="Minimal 8 karakter." required autocomplete="new-password" class="full" />
      <x-field name="phone" type="tel" label="No. WhatsApp" hint="Contoh: 081234567890" autocomplete="tel" />
      <x-field name="gender" type="select" label="Jenis kelamin" required>
        <option value="">Pilih…</option>
        @foreach (['Laki-laki', 'Perempuan'] as $gender)
          <option value="{{ $gender }}" @selected(old('gender') === $gender)>{{ $gender }}</option>
        @endforeach
      </x-field>
      <x-field name="birth_place" label="Tempat lahir" />
      <x-field name="birth_date" type="date" label="Tanggal lahir" required />
      <x-field name="address" type="textarea" rows="2" label="Alamat (RT/RW)" hint="Contoh: Jl. Melati No. 12, RT 03/RW 05" class="full" />
    </div>
    <x-button type="submit" class="btn-block">Buat akun <x-icon name="arrow" /></x-button>
  </form>
  <p class="auth-switch">Sudah punya akun? <a href="{{ route('login', array_filter(['next' => $next])) }}">Masuk</a></p>
@else
  <div>
    <span class="eyebrow">Selamat datang kembali</span>
    <h1 style="margin-top:8px">Masuk ke KreasiWarga</h1>
    <p class="muted" style="margin-top:8px">Lanjutkan pendaftaran, unggah karya, atau cek status verifikasimu.</p>
  </div>
  <form method="post" action="{{ route('login.submit') }}" class="form-stack">
    @csrf
    <input type="hidden" name="next" value="{{ old('next', $next) }}">
    <x-field name="email" type="email" label="Email" required autocomplete="email" />
    <x-field name="password" type="password" label="Kata sandi" required autocomplete="current-password" />
    <x-button type="submit" class="btn-block">Masuk <x-icon name="arrow" /></x-button>
  </form>
  <p class="auth-switch">Belum punya akun? <a href="{{ route('signup', array_filter(['next' => $next])) }}">Daftar gratis</a></p>
@endif
<p class="auth-switch"><a href="{{ route('home') }}">&larr; Kembali ke beranda</a> · <a href="{{ route('admin.login') }}">Masuk sebagai panitia</a></p>
@endsection
