@php($labels = ['Pilih kompetisi', 'Data pendaftaran', 'Unggah poster', 'Ditinjau panitia'])
<ol class="wiz-steps" aria-label="Langkah pengiriman">
  @foreach ($labels as $i => $label)
    <li @class(['done' => $i + 1 < $current]) @if ($i + 1 === $current) aria-current="step" @endif><span class="dot">{{ $i + 1 < $current ? '✓' : $i + 1 }}</span>{{ $label }}</li>
  @endforeach
</ol>
