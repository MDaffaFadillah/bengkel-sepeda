@extends('layouts.app')
@section('judul', 'Kategori Layanan · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => 'Kategori Layanan'])
@endsection
@section('content')
    @if (auth()->user()->role === 'admin')
        <a class="btn btn-success mb-3" href="{{ route('kategori-layanan.create') }}">Tambah kategori layanan</a>
    @endif
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Nama</th><th scope="col">Jumlah layanan</th>@if (auth()->user()->role === 'admin')<th scope="col">Aksi</th>@endif</tr></thead>
                <tbody>
                    @forelse ($semua_kategori as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->layanan_count }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td><div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('kategori-layanan.edit', $item) }}">Ubah</a>
                                    @if (true)
                                        @include('layouts.components.modal-hapus', ['id' => $item->id, 'objek' => 'kategori layanan', 'nama' => $item->nama, 'aksi' => route('kategori-layanan.destroy', $item)])
                                    @endif
                                </div></td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ (auth()->user()->role === 'admin') ? 3 : 2 }}" class="text-body-secondary">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($semua_kategori->hasPages())<div class="card-footer">{{ $semua_kategori->links() }}</div>@endif
    </div>
@endsection
