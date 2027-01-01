<aside class="app-sidebar bengkel-sidebar shadow-sm" data-bs-theme="dark">
    <div class="sidebar-brand justify-content-start px-4">
        <a href="{{ route('dashboard') }}" class="brand-link fw-semibold">
            <i class="bi bi-bicycle me-2" aria-hidden="true"></i> Roda Kota
        </a>
    </div>
    <div class="sidebar-wrapper">
        <nav class="mt-3" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column">
                @foreach ([
                    ['dashboard', 'dashboard', 'Dashboard', 'bi-grid'],
                    ['order-servis.index', 'order-servis.*', 'Order Servis', 'bi-wrench-adjustable'],
                    ['kategori-layanan.index', 'kategori-layanan.*', 'Kategori Layanan', 'bi-bookmarks'],
                    ['layanan.index', 'layanan.*', 'Layanan', 'bi-list-check'],
                    ['rekap.index', 'rekap.*', 'Rekap Bulanan', 'bi-bar-chart'],
                ] as [$tujuan, $pola, $label, $ikon])
                    <li class="nav-item">
                        <a href="{{ route($tujuan) }}" @class(['nav-link', 'active' => request()->routeIs($pola)])>
                            <i class="nav-icon bi {{ $ikon }}" aria-hidden="true"></i><p>{{ $label }}</p>
                        </a>
                    </li>
                @endforeach
                @if (auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('pengguna.index') }}" @class(['nav-link', 'active' => request()->routeIs('pengguna.*')])>
                            <i class="nav-icon bi bi-people" aria-hidden="true"></i><p>Pengguna</p>
                        </a>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</aside>
