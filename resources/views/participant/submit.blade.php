@extends('layouts.participant')

@section('title', 'Kirim Karya')

@section('content')
<x-page-header eyebrow="Kirim Karya" title="Pilih kompetisi, lalu kirim posternya." text="Daftar dulu ke lomba yang kamu pilih, kemudian unggah poster sebelum tenggat." />
@include('partials.wizard-steps', ['current' => 1])

<section class="panel" aria-labelledby="pick-h">
  <div class="panel-h"><h2 id="pick-h">Pilih kompetisi</h2></div>
  <div class="panel-b pick-list" style="padding-top:4px;padding-bottom:4px">
    @forelse ($competitions as $competition)
      @php($reg = $registrations->get($competition->id))
      <article class="active-comp">
        <img src="{{ asset($competition->cover) }}" alt="" width="62" height="78">
        <div class="info">
          <h3>{{ $competition->name }}</h3>
          <p class="sub">{{ $competition->category }}@if ($competition->deadline) · Tutup {{ $competition->deadline->translatedFormat('d M Y') }}@endif</p>
          @if ($competition->ai_policy_label)<span class="ai-rule"><x-icon name="shield" />{{ $competition->ai_policy_label }}</span>@endif
        </div>
        <div class="act">
          @if ($reg)
            <x-status-badge :status="$reg->status" :has-work="$reg->has_work" />
            @include('partials.registration-action', ['row' => $reg])
          @elseif ($competition->open)
            <x-status-badge :open="true" />
            <x-button :href="route('registration.show', $competition->code)" small>Daftar &amp; kirim</x-button>
          @else
            <x-status-badge :open="false" />
          @endif
        </div>
      </article>
    @empty
      <x-empty-state title="Belum ada kompetisi" text="Panitia belum membuka lomba." />
    @endforelse
  </div>
</section>
@endsection
