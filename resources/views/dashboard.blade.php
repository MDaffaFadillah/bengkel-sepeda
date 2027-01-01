@extends('layouts.app')
@section('judul', 'Dashboard · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => 'Dashboard'])
@endsection
@section('content')
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100"><div class="card-body p-4">
                <h2 class="h5"><i class="bi bi-wrench-adjustable me-2" aria-hidden="true"></i>Order Servis</h2>
                <p class="text-body-secondary">Catat layanan dan tarif untuk sepeda yang masuk.</p>
                <a class="btn btn-success" href="{{ route('order-servis.create') }}">Buat order</a>
                <a class="btn btn-link" href="{{ route('order-servis.index') }}">Lihat daftar</a>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card h-100"><div class="card-body p-4">
                <h2 class="h5"><i class="bi bi-bar-chart me-2" aria-hidden="true"></i>Rekap Bulanan</h2>
                <p class="text-body-secondary">Lihat status order dan biaya servis per kategori.</p>
                <a class="btn btn-outline-secondary" href="{{ route('rekap.index') }}">Buka rekap</a>
            </div></div>
        </div>
    </div>
@endsection
