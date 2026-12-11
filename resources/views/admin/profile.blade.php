@extends('layouts.admin')

@section('title', 'Profil panitia')

@section('content')
<x-page-header eyebrow="Profil" title="Profil panitia" />

<form class="panel" method="post" action="{{ route('admin.profile.update') }}" aria-labelledby="ap-h" style="max-width:560px">
  @csrf
  <div class="panel-h"><h2 id="ap-h">Data akun</h2></div>
  <div class="panel-b form-stack">
    <x-field name="nama" label="Nama" :value="$admin->nama_depan" required autocomplete="name" />
    <div><label class="f" for="a-email">Email</label><input id="a-email" class="input" type="email" value="{{ $admin->email }}" readonly></div>
  </div>
  <div class="panel-f"><x-button type="submit" small>Simpan perubahan</x-button></div>
</form>
@endsection
