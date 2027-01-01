<!doctype html>
<html lang="id" data-bs-theme="light">
@include('layouts.components.head')
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        @include('layouts.components.nav')
        @include('layouts.components.sidebar')
        <main class="app-main">
            @yield('breadcrumb')
            <div class="app-content py-3">
                <div class="container-fluid">
                    @include('layouts.components.pesan')
                    <div class="row"><div class="col-12">@yield('content')</div></div>
                </div>
            </div>
        </main>
        @include('layouts.components.footer')
    </div>
    @include('layouts.components.scripts')
    @stack('scripts')
</body>
</html>
