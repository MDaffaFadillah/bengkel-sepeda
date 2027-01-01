@extends('layouts.app')
@php($judul = ($user->exists ? 'Ubah ' : 'Tambah ') . 'pengguna')
@section('judul', $judul . ' · Roda Kota')
@section('breadcrumb')
    @include('layouts.components.content-header', ['judul' => $judul, 'induk' => 'Pengguna', 'kembali' => route('pengguna.index')])
@endsection
@section('content')
    <form class="card form-panel" method="POST" action="{{ $user->exists ? route('pengguna.update', $user) : route('pengguna.store') }}">
        @csrf
        @if ($user->exists)@method('PUT')@endif
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="name">Nama</label>
                <input id="name" class="form-control @error('name') is-invalid @enderror" name="name" type="text" maxlength="100" required value="{{ old('name', $user->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input id="email" class="form-control @error('email') is-invalid @enderror" name="email" type="email" maxlength="150" required value="{{ old('email', $user->email) }}">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="phone">Nomor HP</label>
                <input id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" type="tel" maxlength="20" required value="{{ old('phone', $user->phone) }}">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="role">Peran</label>
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                    @foreach (['petugas', 'admin'] as $peran)
                        <option value="{{ $peran }}" @selected(old('role', $user->role) === $peran)>{{ ucfirst($peran) }}</option>
                    @endforeach
                </select>
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata sandi</label>
                <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password"
                    class="form-control @error('password') is-invalid @enderror" @required(! $user->exists)>
                @if ($user->exists)<div class="form-text">Kosongkan untuk mempertahankan kata sandi.</div>@endif
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="password_confirmation">Konfirmasi kata sandi</label>
                <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation" type="password" maxlength="72" >
                @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="card-footer d-flex gap-2">
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('pengguna.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
@endsection
