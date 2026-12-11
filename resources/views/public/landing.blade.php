@extends('layouts.public')

@section('title', 'Karya warga, dipajang bersama')

@section('content')
<section class="hero">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <span class="eyebrow rise">
        <x-icon name="star" width="16" height="16" style="color:var(--orange)" />
        Lomba kreatif tingkat RT/RW
      </span>
      <h1 class="rise d1" style="margin-top:14px">
        Karya warga,<br>
        <span class="squiggle o">dipajang<svg style="color:var(--yellow)"><use href="#i-squiggle"/></svg></span> bersama.
      </h1>
      <p class="lead rise d2">KreasiWarga mempertemukan warga dan panitia dalam satu tempat. Daftar lomba poster, unggah karyamu, dan pantau proses verifikasinya — semua dari lingkunganmu sendiri.</p>
      <div class="cta rise d3">
        <x-button :href="route('competitions.index')">Jelajahi Kompetisi <x-icon name="arrow" /></x-button>
        <x-button :href="route('gallery.index')" variant="secondary">Lihat Galeri Karya</x-button>
      </div>
      <div class="hero-stats rise d4">
        <div><strong>{{ number_format($stats['competitions'], 0, ',', '.') }}</strong>kompetisi tersedia</div>
        <div><strong>{{ number_format($stats['registrations'], 0, ',', '.') }}</strong>pendaftaran masuk</div>
        <div><strong>{{ number_format($stats['works'], 0, ',', '.') }}</strong>karya terkumpul</div>
      </div>
    </div>
    <div class="hero-art rise d2">
      <span class="sticker s1">Gratis ikut!</span>
      <img src="{{ asset('images/kreasiwarga/hero.jpg') }}" width="1400" height="764" alt="Ilustrasi warga dari berbagai usia memegang poster karya bersama di depan gapura RT/RW">
    </div>
  </div>
</section>

<section class="band" id="cara-ikut" aria-labelledby="how-title">
  <svg class="doodle" width="140" height="80" style="right:4%;top:28px;color:var(--yellow)" aria-hidden="true"><use href="#i-curly"/></svg>
  <div class="wrap">
    <span class="eyebrow" style="color:var(--yellow)">Cara ikut</span>
    <h2 id="how-title" style="margin-top:8px">Empat langkah, dari ide ke panggung.</h2>
    <p class="sub">Tidak perlu jago desain atau paham teknologi. Alurnya sederhana dan statusnya selalu terlihat.</p>
    <ol class="steps" role="list">
      <li class="step">
        <span class="no">Langkah 1</span>
        <div class="ic" style="background:var(--yellow)"><x-icon name="user" /></div>
        <h3>Buat akun</h3>
        <p>Daftar dengan email, lalu lengkapi data diri dan alamat tempat tinggalmu.</p>
      </li>
      <li class="step">
        <span class="no">Langkah 2</span>
        <div class="ic" style="background:var(--pink)"><x-icon name="flag" /></div>
        <h3>Pilih lomba</h3>
        <p>Baca tema, ketentuan, dan jadwal. Klik daftar selagi periode masih dibuka.</p>
      </li>
      <li class="step">
        <span class="no">Langkah 3</span>
        <div class="ic" style="background:#CFE0FB"><x-icon name="upload" /></div>
        <h3>Unggah karya</h3>
        <p>Kirim poster dalam format JPG, PNG, atau PDF sebelum tenggat lomba.</p>
      </li>
      <li class="step">
        <span class="no">Langkah 4</span>
        <div class="ic" style="background:#CFE8D1"><x-icon name="trophy" /></div>
        <h3>Pantau status</h3>
        <p>Lihat status verifikasi dan catatan revisi dari panitia di dashboard-mu.</p>
      </li>
    </ol>
  </div>
</section>

<section class="s" aria-labelledby="comp-title">
  <div class="wrap">
    <div class="shead">
      <div>
        <span class="eyebrow">Sedang berlangsung</span>
        <h2 id="comp-title">Kompetisi pilihan</h2>
        <p>Lomba yang sedang membuka pendaftaran.</p>
      </div>
      <x-button :href="route('competitions.index')" variant="secondary" small>Semua kompetisi <x-icon name="arrow" /></x-button>
    </div>
    @if ($featured->isEmpty())
      <x-empty-state title="Belum ada kompetisi" text="Panitia belum membuka lomba. Silakan cek lagi nanti." />
    @else
      <div class="comp-grid">
        @foreach ($featured as $competition)
          <x-competition-card :competition="$competition" />
        @endforeach
      </div>
    @endif
  </div>
</section>

<section class="s showcase" aria-labelledby="show-title">
  <div class="wrap">
    <div class="shead">
      <div>
        <span class="eyebrow">Galeri warga</span>
        <h2 id="show-title">Dinding karya warga</h2>
        <p>Karya terbaik dari kompetisi, dibuat oleh tetangga-tetangga kita sendiri.</p>
      </div>
      <x-button :href="route('gallery.index')" variant="ghost">Buka galeri lengkap</x-button>
    </div>
    <div class="wall">
      @foreach ($works as $i => $work)
        <x-artwork-card :work="$work" :tilt="$i" />
      @endforeach
      <div class="quote-card">
        <p>{{ $works->isEmpty() ? 'Dinding ini menunggu karya pertamamu.' : 'Karyamu bisa jadi yang berikutnya di dinding ini.' }}</p>
        <x-button :href="route('competitions.index')" variant="secondary" small>Ikut kompetisi <x-icon name="arrow" /></x-button>
      </div>
    </div>
  </div>
</section>

<section class="s" aria-labelledby="ann-title">
  <div class="wrap">
    <div class="shead">
      <div>
        <span class="eyebrow">Kabar terbaru</span>
        <h2 id="ann-title">Pengumuman</h2>
        <p>Jadwal, hasil lomba, dan informasi dari panitia.</p>
      </div>
      <x-button :href="route('announcements.index')" variant="secondary" small>Semua pengumuman <x-icon name="arrow" /></x-button>
    </div>
    <div class="panel">
      @forelse ($announcements as $item)
        <article @class(['ann', 'pinned' => $item->disematkan])>
          <div class="date" aria-hidden="true"><small>{{ $item->tanggal->translatedFormat('M') }}</small><b>{{ $item->tanggal->format('d') }}</b></div>
          <div>
            <h3><a href="{{ route('announcements.index') }}">{{ $item->judul }}</a></h3>
            <p>{{ \Illuminate\Support\Str::limit($item->isi, 160) }}</p>
          </div>
        </article>
      @empty
        <div class="panel-b"><x-empty-state title="Belum ada pengumuman" text="Pengumuman dari panitia akan muncul di sini." /></div>
      @endforelse
    </div>
  </div>
</section>

<section aria-labelledby="cta-title" style="padding-top:72px">
  <div class="wrap">
    <div class="cta-box">
      <svg class="doodle" width="60" height="60" style="right:30%;top:16px;color:var(--yellow)" aria-hidden="true"><use href="#i-spark"/></svg>
      <h2 id="cta-title">Punya ide? Lingkunganmu menunggu karyamu.</h2>
      <x-button :href="$authUser ? route('submit.choose') : route('signup')" variant="secondary">Daftar &amp; ikut lomba <x-icon name="arrow" /></x-button>
    </div>
  </div>
</section>
@endsection
