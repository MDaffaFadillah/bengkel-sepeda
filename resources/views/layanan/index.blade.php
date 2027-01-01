@extends('layouts.app')
@section('judul', 'Layanan · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => 'Layanan'])
@endsection
@section('content')
    @if (auth()->user()->role === 'admin')
        <a class="btn btn-success mb-3" href="{{ route('layanan.create') }}">Tambah layanan</a>
    @endif
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Kode</th><th scope="col">Nama</th><th scope="col">Kategori</th><th scope="col">Jenis</th>@if (auth()->user()->role === 'admin')<th scope="col">Aksi</th>@endif</tr></thead>
                <tbody>
                    @forelse ($semua_layanan as $item)
                        <tr>
                            <td>{{ $item->kode }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kategoriLayanan->nama }}</td>
                            <td>{{ ucfirst($item->jenis) }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td><div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('layanan.edit', $item) }}">Ubah</a>
                                    @if (true)
                                        @include('layouts.components.modal-hapus', ['id' => $item->id, 'objek' => 'layanan', 'nama' => $item->nama, 'aksi' => route('layanan.destroy', $item)])
                                    @endif
                                </div></td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ (auth()->user()->role === 'admin') ? 5 : 4 }}" class="text-body-secondary">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($semua_layanan->hasPages())<div class="card-footer">{{ $semua_layanan->links() }}</div>@endif
    </div>
@endsection
