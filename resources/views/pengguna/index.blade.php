@extends('layouts.app')
@section('judul', 'Pengguna · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => 'Pengguna'])
@endsection
@section('content')
    @if (true)
        <a class="btn btn-success mb-3" href="{{ route('pengguna.create') }}">Tambah pengguna</a>
    @endif
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th scope="col">Nama</th><th scope="col">Email</th><th scope="col">Nomor HP</th><th scope="col">Peran</th>@if (true)<th scope="col">Aksi</th>@endif</tr></thead>
                <tbody>
                    @forelse ($semua_user as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->phone }}</td>
                            <td>{{ ucfirst($item->role) }}</td>
                            @if (true)
                                <td><div class="d-flex flex-wrap gap-2">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('pengguna.edit', $item) }}">Ubah</a>
                                    @if (! auth()->user()->is($item))
                                        @include('layouts.components.modal-hapus', ['id' => $item->id, 'objek' => 'pengguna', 'nama' => $item->name, 'aksi' => route('pengguna.destroy', $item)])
                                    @endif
                                </div></td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ (true) ? 5 : 4 }}" class="text-body-secondary">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($semua_user->hasPages())<div class="card-footer">{{ $semua_user->links() }}</div>@endif
    </div>
@endsection
