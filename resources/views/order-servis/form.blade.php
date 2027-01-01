@extends('layouts.app')
@php
    $judul = $orderServis->exists ? 'Ubah ' . $orderServis->nomor : 'Buat order servis';
    $kategoriTerpilih = old('kategori_layanan_id', $orderServis->kategori_layanan_id);
    $tanggal = old('tanggal_servis', $orderServis->tanggal_servis?->toDateString() ?? now()->toDateString());
    $kode = old('kode_sepeda', $orderServis->kode_sepeda);
    $catatan = old('catatan', $orderServis->catatan);
    $detail = old('detail', $orderServis->exists
        ? $orderServis->detail->map->only(['layanan_id', 'jumlah', 'tarif_satuan'])->all()
        : [[]]);
    $detail = is_array($detail) && count($detail) > 0 ? $detail : [[]];
@endphp
@section('judul', $judul . ' · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => $judul, 'induk' => 'Order Servis', 'kembali' => route('order-servis.index')])
@endsection
@section('content')
    <form id="order-form" class="card" method="POST" enctype="multipart/form-data"
          action="{{ $orderServis->exists ? route('order-servis.update', $orderServis) : route('order-servis.store') }}">
        @csrf
        @if ($orderServis->exists)@method('PUT')@endif
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="tanggal_servis">Tanggal servis</label>
                    <input id="tanggal_servis" name="tanggal_servis" type="date" required
                        value="{{ is_scalar($tanggal) ? $tanggal : '' }}"
                        class="form-control @error('tanggal_servis') is-invalid @enderror">
                    @error('tanggal_servis')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="kode_sepeda">Kode sepeda</label>
                    <input id="kode_sepeda" name="kode_sepeda" required maxlength="24" value="{{ is_scalar($kode) ? $kode : '' }}"
                        class="form-control @error('kode_sepeda') is-invalid @enderror">
                    @error('kode_sepeda')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="kategori_layanan_id">Kategori layanan</label>
                    <select id="kategori_layanan_id" name="kategori_layanan_id" required class="form-select @error('kategori_layanan_id') is-invalid @enderror">
                        <option value="">Pilih kategori</option>
                        @foreach ($semua_kategori as $kategori)
                            <option value="{{ $kategori->id }}" @selected($kategoriTerpilih == $kategori->id)>{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                    @error('kategori_layanan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="catatan">Catatan</label>
                    <textarea id="catatan" name="catatan" rows="2" maxlength="500"
                        class="form-control @error('catatan') is-invalid @enderror">{{ is_scalar($catatan) ? $catatan : '' }}</textarea>
                    @error('catatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="foto">Foto kondisi sepeda</label>
                    @if ($orderServis->foto)
                        @php($urlFoto = Storage::disk('public')->url($orderServis->foto))
                        <a class="d-block small mb-2" href="{{ $urlFoto }}">
                            <img class="rounded border me-2" width="72" src="{{ $urlFoto }}" alt="">Foto saat ini
                        </a>
                    @endif
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png"
                        class="form-control @error('foto') is-invalid @enderror" aria-describedby="ketentuan-foto">
                    <div class="form-text" id="ketentuan-foto">Opsional. JPG, JPEG, atau PNG, maksimal 2 MiB.</div>
                    @error('foto')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
            <section class="detail-editor mt-4 pt-4" aria-labelledby="judul-detail">
                <h2 id="judul-detail" class="h5">Detail layanan</h2>
                @error('detail')<div class="text-danger mb-2">{{ $message }}</div>@enderror
                <div id="detail-list">
                    @foreach ($detail as $index => $baris)
                        @include('order-servis.baris', ['index' => $index, 'baris' => is_array($baris) ? $baris : []])
                    @endforeach
                </div>
                <button id="tambah-detail" class="btn btn-outline-success btn-sm mt-1" type="button">Tambah layanan</button>
                <template id="template-detail">
                    @include('order-servis.baris', ['index' => '__index__', 'baris' => []])
                </template>
            </section>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-success">Simpan draf</button>
            <a class="btn btn-outline-secondary" href="{{ $orderServis->exists ? route('order-servis.show', $orderServis) : route('order-servis.index') }}">Batal</a>
        </div>
    </form>
@endsection
@push('scripts')
    <script src="{{ asset('js/order-servis.js') }}" defer></script>
@endpush
