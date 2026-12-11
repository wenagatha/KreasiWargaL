@extends('layouts.public')

@section('title', $competition->name)
@section('description', $competition->tagline)

@section('content')
<div class="wrap">
  <div class="detail">
    <div class="poster"><img src="{{ asset($competition->cover) }}" alt="Sampul lomba {{ $competition->name }}"></div>
    <div>
      <a href="{{ route('competitions.index') }}" class="muted" style="font-size:13px;font-weight:700">&larr; Semua kompetisi</a>
      <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap;align-items:center">
        <span class="eyebrow">{{ $competition->category }}</span>
        <x-status-badge :open="$competition->open" />
      </div>
      <h1>{{ $competition->name }}</h1>
      @if ($competition->description)<p style="font-size:16px;max-width:620px">{{ $competition->description }}</p>@endif

      <div class="facts">
        <div class="fact"><small>Cakupan</small><b>{{ $competition->scope }}</b></div>
        <div class="fact"><small>{{ $competition->open ? 'Pendaftaran tutup' : 'Pendaftaran ditutup' }}</small><b>{{ $competition->deadline ? $competition->deadline->translatedFormat('d M Y') : 'Belum ditentukan' }}</b></div>
        <div class="fact"><small>Peserta terdaftar</small><b>{{ $competition->participants }}</b></div>
      </div>

      @if ($competition->ai_policy_label)
        <p class="ai-rule" style="margin-bottom:22px"><x-icon name="shield" />{{ $competition->ai_policy_label }}</p>
      @endif

      <div class="row" style="margin-bottom:34px">
        @if (! $competition->open && ! $registration)
          <span class="badge b-closed">Pendaftaran sudah ditutup</span>
        @elseif ($registration && $registration->karya_id)
          <x-button :href="route('submissions')">Lihat karya saya <x-icon name="arrow" /></x-button>
        @elseif ($registration)
          <x-button :href="route('work.show', $competition->code)">Lanjut unggah poster <x-icon name="arrow" /></x-button>
        @elseif ($authUser)
          <x-button :href="route('registration.show', $competition->code)">Daftar lomba ini <x-icon name="arrow" /></x-button>
        @else
          <x-button :href="route('registration.show', $competition->code)">Masuk &amp; daftar <x-icon name="arrow" /></x-button>
          <x-button :href="route('signup')" variant="secondary">Buat akun baru</x-button>
        @endif
      </div>

      @if ($competition->rules)
        <section class="panel" aria-labelledby="rules-h">
          <div class="panel-h"><h2 id="rules-h">Ketentuan lomba</h2></div>
          <div class="panel-b">
            <ul class="rules">
              @foreach ($competition->rules as $rule)
                <li><x-icon name="check" />{{ $rule }}</li>
              @endforeach
            </ul>
          </div>
        </section>
      @endif
    </div>
  </div>
</div>
@endsection
