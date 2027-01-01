<!doctype html>
<html lang="id" data-bs-theme="light">
@section('judul', 'Masuk · Roda Kota')
@include('layouts.components.head')
<body class="login-page">
    <main class="login-box">
        <div class="card shadow-sm rounded-3">
            <div class="card-body p-4">
                <div class="text-success fw-semibold mb-3"><i class="bi bi-bicycle me-2" aria-hidden="true"></i>Bengkel Sepeda Roda Kota</div>
                <h1 class="h4 mb-4">Masuk</h1>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor HP</label>
                        <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
                            type="tel" autocomplete="username" autofocus required value="{{ is_string(old('phone')) ? old('phone') : '' }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                            type="password" autocomplete="current-password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" @checked(old('remember'))>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <button class="btn btn-success w-100">Masuk</button>
                </form>
            </div>
        </div>
    </main>
    @include('layouts.components.scripts')
</body>
</html>
