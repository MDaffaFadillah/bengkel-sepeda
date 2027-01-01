<nav class="app-header navbar navbar-expand bg-white border-bottom">
    <div class="container-fluid">
        <button class="btn btn-light" type="button" data-lte-toggle="sidebar" aria-label="Buka atau tutup menu">
            <i class="bi bi-list" aria-hidden="true"></i><span class="ms-1 d-lg-none">Menu</span>
        </button>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <div class="text-end lh-sm">
                <div class="fw-semibold">{{ auth()->user()->name }}</div>
                <small class="text-body-secondary">{{ ucfirst(auth()->user()->role) }}</small>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-secondary btn-sm">Keluar</button>
            </form>
        </div>
    </div>
</nav>
