
@extends('layouts.panitia')

@section('title', 'Kelola Lomba')

@section('content')
<x-page-header
    eyebrow="Panitia"
    title="Kelola lomba"
    text="Tambah, lihat, dan kelola kompetisi yang tersedia."
/>

<div class="toolbar" style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:24px;">
    <div>
        <strong>{{ $lombas->count() }}</strong> lomba terdaftar
    </div>

    <a href="{{ route('panitia.lomba.create') }}" class="btn btn-primary">
        <x-icon name="plus" />
        Tambah lomba
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama lomba</th>
                <th>Cakupan</th>
                <th>Batas pendaftaran</th>
                <th>Peserta</th>
                <th>Status</th>
                <th>Pembuat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($lombas as $lomba)
                <tr>
                    <td>
                        <strong>{{ $lomba->nama }}</strong>
                        <div class="muted">{{ $lomba->kategori ?? 'Tanpa kategori' }}</div>
                    </td>

                    <td>
                        {{ $lomba->cakupan === 'semua' ? 'Semua RT' : $lomba->rts->count().' RT dipilih' }}
                    </td>

                    <td>
                        {{ $lomba->batas_pendaftaran?->format('d M Y H:i') ?? '-' }}
                    </td>

                    <td>{{ $lomba->karya_count }}</td>

                    <td>{{ ucfirst($lomba->status) }}</td>

                    <td>{{ $lomba->pembuat?->name ?? '-' }}</td>

                    <td>
                        @if ($lomba->dibuat_oleh === auth()->id())
                            <a href="{{ route('panitia.lomba.edit', $lomba) }}">Edit</a>

                            <form
                                method="POST"
                                action="{{ route('panitia.lomba.destroy', $lomba) }}"
                                onsubmit="return confirm('Yakin ingin menghapus lomba ini?')"
                                style="display:inline"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        @else
                            <span class="muted">Hanya bisa dilihat</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:32px;">
                        Belum ada lomba yang terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
