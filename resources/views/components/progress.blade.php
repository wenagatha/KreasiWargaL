@props(['step' => 1])
<div>
  <div class="progress" role="img" aria-label="Tahap {{ $step }} dari 4"><span @class(['on' => $step >= 1])></span><span @class(['on' => $step >= 2])></span><span @class(['on' => $step >= 3])></span><span @class(['on' => $step >= 4])></span></div>
  <div class="plabel"><span>Daftar</span><span>Unggah</span><span>Ditinjau</span><span>Verifikasi</span></div>
</div>
