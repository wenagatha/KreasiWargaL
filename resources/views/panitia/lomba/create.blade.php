
@extends('layouts.panitia')

@section('title', 'Tambah Lomba')

@section('content')
<x-page-header
    eyebrow="Kelola Lomba"
    title="Tambah lomba"
    text="Isi informasi kompetisi yang ingin diselenggarakan."
>
    <x-slot:actions>
        <a href="{{ route('panitia.lomba.index') }}" class="btn">Batal</a>
        <button type="submit" form="lomba-form" class="btn btn-primary">Simpan lomba</button>
    </x-slot:actions>
</x-page-header>

<form id="lomba-form" method="POST" action="{{ route('panitia.lomba.store') }}" class="lomba-form-card" enctype="multipart/form-data">
    @csrf

    <div class="lomba-form-grid">
        <div class="lomba-form-column">
            <x-field name="nama" label="Nama lomba" required maxlength="200" placeholder="Contoh: Lomba Desain Poster 17 Agustus" />
            <x-field name="tagline" label="Tagline" placeholder="Slogan atau tema singkat lomba" />
            <x-field name="kategori" label="Kategori" placeholder="Contoh: Lingkungan / Seni / Umum" />
            <x-field name="deskripsi" type="textarea" label="Deskripsi lomba" rows="5" placeholder="Tuliskan deskripsi singkat, latar belakang, dan tujuan lomba." />
            <x-field name="ketentuan_text" type="textarea" label="Ketentuan lomba" rows="5" placeholder="Tulis satu ketentuan pada setiap baris." />
        </div>

        <div class="lomba-form-column">
            <section class="lomba-form-panel">
                <h2>Upload Gambar / Cover Lomba</h2>
                <div class="lomba-upload">
                    <span class="lomba-upload-icon"><x-icon name="upload" /></span>
                    <strong>Pilih gambar dari komputer</strong>
                    <small>JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    <x-field name="cover" type="file" label="File gambar" accept=".jpg,.jpeg,.png,.webp" />
                    <small>Atau isi URL / path gambar (dipakai kalau tidak ada file):</small>
                    <x-field name="gambar" label="Path atau URL gambar" placeholder="images/kreasiwarga/poster-1.jpg" />
                </div>
            </section>

            <section class="lomba-form-panel">
                <h2>Jadwal Pendaftaran</h2>
                <x-field name="buka_pendaftaran" type="datetime-local" label="Waktu buka pendaftaran" />
                <x-field name="batas_pendaftaran" type="datetime-local" label="Batas pendaftaran" required />
            </section>

            <section class="lomba-form-panel">
                <h2>Cakupan Peserta</h2>
                <x-field name="cakupan" type="select" label="Cakupan peserta" required>
                    <option value="semua" @selected(old('cakupan', 'semua') === 'semua')>Semua RT</option>
                    <option value="rt" @selected(old('cakupan') === 'rt')>RT tertentu</option>
                </x-field>

                <div id="pilihan-rt" class="lomba-rt-options" hidden>
                    <span class="lomba-field-label">Pilih RT peserta</span>

                    @forelse ($rts as $rt)
                        <label>
                            <input
                                type="checkbox"
                                name="rt_ids[]"
                                value="{{ $rt->id }}"
                                @checked(in_array($rt->id, old('rt_ids', [])))
                            >
                            {{ $rt->nama }} ({{ $rt->kode }})
                        </label>
                    @empty
                        <p class="muted">Belum ada data RT aktif.</p>
                    @endforelse

                    @error('rt_ids') <p class="field-err">{{ $message }}</p> @enderror
                    @error('rt_ids.*') <p class="field-err">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="lomba-form-panel">
                <h2>Status Lomba</h2>
                <x-field name="status" type="select" label="Status lomba" required>
                    <option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
                    <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                    <option value="selesai" @selected(old('status') === 'selesai')>Selesai</option>
                </x-field>
            </section>
        </div>
    </div>

    <div class="lomba-form-actions">
        <button type="submit" class="btn btn-primary">Simpan lomba</button>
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
