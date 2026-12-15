
@extends('layouts.panitia')

@section('title', 'Edit Lomba')

@section('content')
<x-page-header
    eyebrow="Kelola Lomba"
    title="Edit lomba"
    text="Perbarui informasi dan pengaturan kompetisi."
/>

<form method="POST" action="{{ route('panitia.lomba.update', $lomba) }}" enctype="multipart/form-data" class="form-card">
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

    <div class="form-group">
        @if ($lomba->cover_url)
        <label>Cover saat ini</label>
        <p><img src="{{ $lomba->cover_url }}" alt="Cover {{ $lomba->nama }}" style="max-width:200px; max-height:240px; object-fit:cover;"></p>
        @endif
        <label for="f-gambar">File cover lomba</label>
        <input type="file" id="f-gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
        <small>JPG, JPEG, PNG, atau WebP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti cover.</small>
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
        <label for="rt_id">RT peserta *</label>
        <select name="rt_id" id="rt_id">
            <option value="">Pilih RT</option>
            @foreach ($rts as $rt)
                <option
                    value="{{ $rt->id }}"
                    @selected((string) old('rt_id', $lomba->rts->first()?->id) === (string) $rt->id)
                >
                    {{ $rt->nama }} ({{ $rt->kode }})
                </option>
            @endforeach
        </select>

        @if ($rts->isEmpty())
            <small>Akun panitia ini belum memiliki RT aktif.</small>
        @endif

        @error('rt_id') <small class="error">{{ $message }}</small> @enderror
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
    const cakupan = document.querySelector('[name="cakupan"]');
    const pilihanRt = document.getElementById('pilihan-rt');
    const rtSelect = document.getElementById('rt_id');

    function aturPilihanRt() {
        pilihanRt.hidden = cakupan.value !== 'rt';
        rtSelect.required = cakupan.value === 'rt';
    }

    cakupan.addEventListener('change', aturPilihanRt);
    aturPilihanRt();
</script>
@endsection
