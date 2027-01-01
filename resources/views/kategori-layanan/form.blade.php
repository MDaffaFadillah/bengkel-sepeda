@extends('layouts.app')
@php($judul = ($kategoriLayanan->exists ? 'Ubah ' : 'Tambah ') . 'kategori layanan')
@section('judul', $judul . ' · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => $judul, 'induk' => 'Kategori Layanan', 'kembali' => route('kategori-layanan.index')])
@endsection
@section('content')
    <form class="card form-panel" method="POST" action="{{ $kategoriLayanan->exists ? route('kategori-layanan.update', $kategoriLayanan) : route('kategori-layanan.store') }}">
        @csrf
        @if ($kategoriLayanan->exists)@method('PUT')@endif
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="nama">Nama kategori</label>
                <input id="nama" class="form-control @error('nama') is-invalid @enderror" name="nama" type="text" maxlength="80" required value="{{ old('nama', $kategoriLayanan->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('kategori-layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
