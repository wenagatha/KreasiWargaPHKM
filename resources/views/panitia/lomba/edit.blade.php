@extends('layouts.panitia')

@section('title', 'Edit Lomba')

@section('content')
<x-page-header
    eyebrow="Kelola Lomba"
    title="Edit lomba"
    text="Perbarui informasi dan pengaturan kompetisi."
>
    <x-slot:actions>
        <a href="{{ route('panitia.lomba.index') }}" class="btn">Batal</a>
        <button type="submit" form="lomba-form" class="btn btn-primary">Simpan perubahan</button>
    </x-slot:actions>
</x-page-header>

<form id="lomba-form" method="POST" action="{{ route('panitia.lomba.update', $lomba) }}" class="lomba-form-card" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="lomba-form-grid">
        <div class="lomba-form-column">
            <x-field name="nama" label="Nama lomba" required maxlength="200" :value="$lomba->nama" />
            <x-field name="tagline" label="Tagline" :value="$lomba->tagline" />
            <x-field name="kategori" label="Kategori" :value="$lomba->kategori" />
            <x-field name="deskripsi" type="textarea" label="Deskripsi lomba" rows="5" :value="$lomba->deskripsi" />
            <x-field
                name="ketentuan_text"
                type="textarea"
                label="Ketentuan lomba"
                rows="5"
                hint="Tulis satu ketentuan pada setiap baris."
                :value="implode(chr(10), $lomba->ketentuan ?? [])"
            />
        </div>

        <div class="lomba-form-column">
            <section class="lomba-form-panel">
                <h2>Upload Gambar / Cover Lomba</h2>
                <div class="lomba-upload">
                    @if ($lomba->cover_url)
                        <figure class="lomba-cover-preview">
                            <img src="{{ $lomba->cover_url }}" alt="Cover {{ $lomba->nama }}">
                            <figcaption>Cover saat ini</figcaption>
                        </figure>
                    @endif
                    <span class="lomba-upload-icon"><x-icon name="upload" /></span>
                    <strong>Pilih file gambar cover</strong>
                    <small>Kosongkan jika tidak ingin mengganti cover. JPG, JPEG, PNG, atau WebP. Maksimal 5 MB.</small>
                    <x-field
                        name="gambar"
                        type="file"
                        label="File cover lomba"
                        accept=".jpg,.jpeg,.png,.webp"
                    />
                </div>
            </section>

            <section class="lomba-form-panel">
                <h2>Jadwal Pendaftaran</h2>
                <x-field
                    name="buka_pendaftaran"
                    type="datetime-local"
                    label="Waktu buka pendaftaran"
                    :value="$lomba->buka_pendaftaran?->format('Y-m-d\TH:i')"
                />
                <x-field
                    name="batas_pendaftaran"
                    type="datetime-local"
                    label="Batas pendaftaran"
                    required
                    :value="$lomba->batas_pendaftaran?->format('Y-m-d\TH:i')"
                />
            </section>

            <section class="lomba-form-panel">
                <h2>Cakupan Peserta</h2>
                <x-field name="cakupan" type="select" label="Cakupan peserta" required>
                    <option value="semua" @selected(old('cakupan', $lomba->cakupan) === 'semua')>Semua RT</option>
                    <option value="rt" @selected(old('cakupan', $lomba->cakupan) === 'rt')>RT tertentu</option>
                </x-field>

                <div id="pilihan-rt" class="lomba-rt-options" hidden>
                    <x-field
                        name="rt_id"
                        type="select"
                        label="RT peserta"
                        :required="old('cakupan', $lomba->cakupan) === 'rt'"
                    >
                        <option value="">Pilih RT</option>
                        @foreach ($rts as $rt)
                            <option
                                value="{{ $rt->id }}"
                                @selected((string) old('rt_id', $lomba->rts->first()?->id) === (string) $rt->id)
                            >
                                {{ $rt->nama }} ({{ $rt->kode }})
                            </option>
                        @endforeach
                    </x-field>

                    @if ($rts->isEmpty())
                        <p class="muted">RT aktif untuk akun panitia ini belum ditetapkan.</p>
                    @endif
                    @error('rt_id') <p class="field-err">{{ $message }}</p> @enderror
                </div>
            </section>

            <section class="lomba-form-panel">
                <h2>Status Lomba</h2>
                <x-field name="status" type="select" label="Status lomba" required>
                    <option value="aktif" @selected(old('status', $lomba->status) === 'aktif')>Aktif</option>
                    <option value="draft" @selected(old('status', $lomba->status) === 'draft')>Draft</option>
                    <option value="selesai" @selected(old('status', $lomba->status) === 'selesai')>Selesai</option>
                </x-field>
            </section>
        </div>
    </div>

    <div class="lomba-form-actions">
        <button type="submit" class="btn btn-primary">Simpan perubahan</button>
        <a href="{{ route('panitia.lomba.index') }}" class="btn">Batal</a>
    </div>
</form>

<script>
    const cakupan = document.querySelector('[name="cakupan"]');
    const pilihanRt = document.getElementById('pilihan-rt');
    const rtSelect = document.querySelector('[name="rt_id"]');

    function aturPilihanRt() {
        pilihanRt.hidden = cakupan.value !== 'rt';
        rtSelect.required = cakupan.value === 'rt';
    }

    cakupan.addEventListener('change', aturPilihanRt);
    aturPilihanRt();
</script>
@endsection
