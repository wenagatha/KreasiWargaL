
@extends('layouts.panitia')

@section('title', 'Edit Lomba')

@section('content')
<x-page-header
    eyebrow="Kelola Lomba"
    title="Edit lomba"
    text="Perbarui informasi dan pengaturan kompetisi."
/>

<form method="POST" action="{{ route('panitia.lomba.update', $lomba) }}" class="form-card" enctype="multipart/form-data>
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="nama">Nama lomba *</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $lomba->nama) }}" required maxlength="200">
        @error('nama') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="tagline">Tagline</label>
        <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $lomba->tagline) }}">
        @error('tagline') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="deskripsi">Deskripsi lomba</label>
        <textarea id="deskripsi" name="deskripsi" rows="5">{{ old('deskripsi', $lomba->deskripsi) }}</textarea>
        @error('deskripsi') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="kategori">Kategori</label>
        <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $lomba->kategori) }}">
        @error('kategori') <small class="error">{{ $message }}</small> @enderror
    </div>

    @if ($lomba->cover_url)
    <div class="form-group">
        <label>Cover saat ini</label>
        <img src="{{ $lomba->cover_url }}" alt="Cover {{ $lomba->nama }}" style="max-width:200px;border:2px solid var(--navy);border-radius:var(--r-md)">
    </div>
    @endif
    
    <div class="form-group">
        <label for="cover">Ganti cover dari komputer (JPG/PNG/WEBP, maks 2 MB)</label>
        <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp">
        @error('cover') <small class="error">{{ $message }}</small> @enderror</div>
        
    <div class="form-group">
        <label for="gambar">Atau path / URL gambar</label>
        <input type="text" id="gambar" name="gambar" value="{{ old('gambar', $lomba->gambar) }}">
        @error('gambar') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="buka_pendaftaran">Waktu buka pendaftaran</label>
        <input
            type="datetime-local"
            id="buka_pendaftaran"
            name="buka_pendaftaran"
            value="{{ old('buka_pendaftaran', $lomba->buka_pendaftaran?->format('Y-m-d\TH:i')) }}"
        >
        @error('buka_pendaftaran') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="batas_pendaftaran">Batas pendaftaran *</label>
        <input
            type="datetime-local"
            id="batas_pendaftaran"
            name="batas_pendaftaran"
            value="{{ old('batas_pendaftaran', $lomba->batas_pendaftaran?->format('Y-m-d\TH:i')) }}"
            required
        >
        @error('batas_pendaftaran') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="cakupan">Cakupan peserta *</label>
        <select name="cakupan" id="cakupan" required>
            <option value="semua" @selected(old('cakupan', $lomba->cakupan) === 'semua')>Semua RT</option>
            <option value="rt" @selected(old('cakupan', $lomba->cakupan) === 'rt')>RT tertentu</option>
        </select>
        @error('cakupan') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group" id="pilihan-rt" hidden>
        <label>Pilih RT peserta</label>

        @forelse ($rts as $rt)
            <label style="display:flex; align-items:center; gap:8px; margin:8px 0;">
                <input
                    type="checkbox"
                    name="rt_ids[]"
                    value="{{ $rt->id }}"
                    @checked(in_array($rt->id, old('rt_ids', $lomba->rts->pluck('id')->all())))
                >
                {{ $rt->nama }} ({{ $rt->kode }})
            </label>
        @empty
            <p>Belum ada data RT aktif.</p>
        @endforelse

        @error('rt_ids') <small class="error">{{ $message }}</small> @enderror
        @error('rt_ids.*') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group">
        <label for="ketentuan_text">Ketentuan lomba</label>
        <textarea
            id="ketentuan_text"
            name="ketentuan_text"
            rows="5"
            placeholder="Tulis satu ketentuan pada setiap baris."
        >{{ old('ketentuan_text', implode("\n", $lomba->ketentuan ?? [])) }}</textarea>
    </div>

    <div class="form-group">
        <label for="status">Status lomba *</label>
        <select name="status" id="status" required>
            <option value="aktif" @selected(old('status', $lomba->status) === 'aktif')>Aktif</option>
            <option value="draft" @selected(old('status', $lomba->status) === 'draft')>Draft</option>
            <option value="selesai" @selected(old('status', $lomba->status) === 'selesai')>Selesai</option>
        </select>
        @error('status') <small class="error">{{ $message }}</small> @enderror
    </div>

    <div style="display:flex; gap:12px; margin-top:24px;">
        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('panitia.lomba.index') }}" class="btn">Batal</a>
    </div>
</form>

<script>
    const cakupan = document.getElementById('cakupan');
    const pilihanRt = document.getElementById('pilihan-rt');

    function aturPilihanRt() {
        pilihanRt.hidden = cakupan.value !== 'rt';
    }

    cakupan.addEventListener('change', aturPilihanRt);
    aturPilihanRt();
</script>
@endsection
