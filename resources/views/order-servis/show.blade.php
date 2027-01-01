@extends('layouts.app')
@section('judul', $orderServis->nomor . ' · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => $orderServis->nomor, 'induk' => 'Order Servis', 'kembali' => route('order-servis.index')])
@endsection
@section('content')
    <div class="card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Status</dt><dd class="col-sm-9">@include('order-servis.status')</dd>
                <dt class="col-sm-3">Tanggal servis</dt><dd class="col-sm-9">{{ $orderServis->tanggal_servis->format('d-m-Y') }}</dd>
                <dt class="col-sm-3">Kode sepeda</dt><dd class="col-sm-9">{{ $orderServis->kode_sepeda }}</dd>
                <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $orderServis->kategoriLayanan->nama }}</dd>
                <dt class="col-sm-3">Pencatat</dt><dd class="col-sm-9">{{ $orderServis->pencatat->name }}</dd>
                <dt class="col-sm-3">Catatan</dt><dd class="col-sm-9 text-break">{{ $orderServis->catatan ?? '—' }}</dd>
            </dl>
            @if ($orderServis->foto)
                <img class="foto-servis rounded border mt-2" src="{{ Storage::disk('public')->url($orderServis->foto) }}" alt="Foto kondisi sepeda {{ $orderServis->kode_sepeda }}">
            @endif
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Layanan</th><th scope="col" class="text-end">Jumlah</th><th scope="col" class="text-end">Tarif satuan</th><th scope="col" class="text-end">Subtotal</th></tr></thead>
                <tbody>
                    @foreach ($orderServis->detail as $baris)
                        <tr>
                            <td>{{ $baris->layanan->kode }} · {{ $baris->layanan->nama }}</td>
                            <td class="text-end">{{ $baris->jumlah }}</td>
                            <td class="text-end text-nowrap">Rp{{ number_format($baris->tarif_satuan, 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">Rp{{ number_format($baris->subtotal(), 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr><th scope="row" colspan="3" class="text-end">Total biaya</th><td class="text-end fw-semibold text-nowrap">Rp{{ number_format($orderServis->total_biaya, 0, ',', '.') }}</td></tr></tfoot>
            </table>
        </div>
        @can('update', $orderServis)
            <div class="card-footer d-flex flex-wrap align-items-center gap-2">
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('order-servis.edit', $orderServis) }}">Ubah</a>
                @can('delete', $orderServis)
                    @include('layouts.components.modal-hapus', ['id' => $orderServis->id, 'objek' => 'order', 'nama' => $orderServis->nomor, 'aksi' => route('order-servis.destroy', $orderServis)])
                @endcan
                @can('finalkan', $orderServis)
                    <button class="btn btn-sm btn-success ms-sm-auto" type="button" data-bs-toggle="modal" data-bs-target="#final-order">Finalkan</button>
                    <div class="modal fade" id="final-order" tabindex="-1" aria-labelledby="judul-final" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
                            <div class="modal-header">
                                <h2 class="modal-title fs-5" id="judul-final">Finalkan order?</h2>
                                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
                            </div>
                            <div class="modal-body">Order {{ $orderServis->nomor }} akan dikunci setelah difinalkan.</div>
                            <div class="modal-footer">
                                <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Batal</button>
                                <form action="{{ route('order-servis.final', $orderServis) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-success">Finalkan order</button>
                                </form>
                            </div>
                        </div></div>
                    </div>
                @endcan
            </div>
        @endcan
    </div>
@endsection
