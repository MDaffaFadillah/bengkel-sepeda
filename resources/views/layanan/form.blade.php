@extends('layouts.app')
@php($judul = ($layanan->exists ? 'Ubah ' : 'Tambah ') . 'layanan')
@section('judul', $judul . ' · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => $judul, 'induk' => 'Layanan', 'kembali' => route('layanan.index')])
@endsection
@section('content')
    <form class="card form-panel" method="POST" action="{{ $layanan->exists ? route('layanan.update', $layanan) : route('layanan.store') }}">
        @csrf
        @if ($layanan->exists)@method('PUT')@endif
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="kategori_layanan_id">Kategori layanan</label>
                <select class="form-select @error('kategori_layanan_id') is-invalid @enderror" id="kategori_layanan_id" name="kategori_layanan_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($semua_kategori as $kategori)
                        <option value="{{ $kategori->id }}" @selected(old('kategori_layanan_id', $layanan->kategori_layanan_id) == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_layanan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="kode">Kode layanan</label>
                <input id="kode" class="form-control @error('kode') is-invalid @enderror" name="kode" type="text" maxlength="20" required value="{{ old('kode', $layanan->kode) }}">
                @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="nama">Nama layanan</label>
                <input id="nama" class="form-control @error('nama') is-invalid @enderror" name="nama" type="text" maxlength="100" required value="{{ old('nama', $layanan->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <fieldset class="mb-3">
                <legend class="form-label fs-6">Jenis layanan</legend>
                @foreach ($semua_jenis as $nilai => $teks)
                    <div class="form-check form-check-inline">
                        <input type="radio" id="jenis-{{ $nilai }}" name="jenis" value="{{ $nilai }}" required
                               class="form-check-input @error('jenis') is-invalid @enderror" @checked(old('jenis', $layanan->jenis) === $nilai)>
                        <label class="form-check-label" for="jenis-{{ $nilai }}">{{ $teks }}</label>
                    </div>
                @endforeach
                @error('jenis')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </fieldset>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
