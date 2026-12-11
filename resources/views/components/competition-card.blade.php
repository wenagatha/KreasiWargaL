@props(['competition'])
<article class="comp">
  <a href="{{ route('competitions.show', $competition->code) }}" class="cover" aria-label="Lihat {{ $competition->name }}">
    <img src="{{ asset($competition->cover) }}" alt="Sampul lomba {{ $competition->name }}" loading="lazy">
    <x-status-badge :open="$competition->open" />
  </a>
  <div class="body">
    <span class="cat">{{ $competition->category }}</span>
    <h3><a href="{{ route('competitions.show', $competition->code) }}">{{ $competition->name }}</a></h3>
    @if ($competition->tagline)<p style="font-size:14px;color:var(--navy-soft)">{{ $competition->tagline }}</p>@endif
    <div class="meta">
      @if ($competition->deadline)
        <span><x-icon name="cal" />{{ $competition->open ? 'Tutup' : 'Ditutup' }} {{ $competition->deadline->translatedFormat('d M Y') }}</span>
      @endif
      <span><x-icon name="users" />{{ $competition->participants }} peserta</span>
    </div>
  </div>
</article>
