@extends('layouts.app')
@section('judul', 'Order Servis · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => 'Order Servis'])
@endsection
@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
        <form class="d-flex flex-wrap align-items-end gap-2" method="GET" action="{{ route('order-servis.index') }}">
            <div>
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Enums\StatusOrderServis::cases() as $pilihan)
                        <option value="{{ $pilihan->value }}" @selected($status === $pilihan->value)>{{ $pilihan->name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-outline-secondary">Terapkan</button>
        </form>
        <a class="btn btn-success" href="{{ route('order-servis.create') }}">Buat order</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Nomor order</th><th scope="col">Tanggal</th><th scope="col">Sepeda</th><th scope="col">Kategori</th><th scope="col">Pencatat</th><th scope="col">Status</th><th scope="col" class="text-end">Total</th></tr></thead>
                <tbody>
                    @forelse ($semua_order as $orderServis)
                        <tr>
                            <th scope="row"><a href="{{ route('order-servis.show', $orderServis) }}">{{ $orderServis->nomor }}</a></th>
                            <td>{{ $orderServis->tanggal_servis->format('d-m-Y') }}</td>
                            <td>{{ $orderServis->kode_sepeda }}</td>
                            <td>{{ $orderServis->kategoriLayanan->nama }}<small class="d-block text-body-secondary">{{ $orderServis->detail_count }} layanan</small></td>
                            <td>{{ $orderServis->pencatat->name }}</td>
                            <td>@include('order-servis.status')</td>
                            <td class="text-end text-nowrap">Rp{{ number_format($orderServis->total_biaya, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td class="text-body-secondary" colspan="7">Belum ada order untuk filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($semua_order->hasPages())<div class="card-footer">{{ $semua_order->links() }}</div>@endif
    </div>
@endsection
