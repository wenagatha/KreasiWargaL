@props(['work', 'tilt' => 1])
<figure class="polaroid t{{ ($tilt % 3) + 1 }}">
  <span class="tape" aria-hidden="true"></span>
  @if ($work->has_rank)<span class="win">{{ $work->peringkat }}</span>@endif
  <a href="{{ route('gallery.show', $work->id) }}" aria-label="Lihat karya {{ $work->judul }}">
    <img src="{{ route('gallery.image', $work->id) }}" alt="Poster “{{ $work->judul }}” karya {{ $work->nama_peserta }}" loading="lazy">
  </a>
  <figcaption class="cap"><b>{{ $work->judul }}</b>{{ $work->nama_peserta }} · {{ $work->asal }}</figcaption>
</figure>
