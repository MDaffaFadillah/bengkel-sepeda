@extends('layouts.app')
@section('judul', 'Rekap Bulanan · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => 'Rekap Bulanan'])
@endsection
@section('content')
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
        <form class="d-flex flex-wrap align-items-end gap-2" method="GET" action="{{ route('rekap.index') }}">
            <div>
                <label class="form-label" for="bulan">Bulan servis</label>
                <input class="form-control" id="bulan" name="bulan" type="month" required value="{{ $bulan }}">
            </div>
            <button class="btn btn-outline-secondary">Tampilkan</button>
        </form>
        <a class="btn btn-success" href="{{ route('rekap.cetak', ['bulan' => $bulan]) }}">Cetak PDF</a>
    </div>
    <div class="card"><div class="table-responsive">
        @include('rekap.tabel')
    </div></div>
@endsection
