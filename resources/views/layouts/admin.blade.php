<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>E-Voting Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" data-lte-toggle="sidebar" href="#" role="button"><i class="bi bi-list"></i></a></li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown user-menu">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ Auth::user()->foto ? asset('storage/foto_profil/' . Auth::user()->foto) : asset('adminlte/dist/assets/img/user2-160x160.jpg') }}" class="user-image rounded-circle shadow" alt="User Image">
                            <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <li class="user-header text-bg-primary">
                                <img src="{{ Auth::user()->foto ? asset('storage/foto_profil/' . Auth::user()->foto) : asset('adminlte/dist/assets/img/user2-160x160.jpg') }}" class="rounded-circle shadow" alt="User Image">
                                <p>{{ Auth::user()->name }} - {{ ucfirst(Auth::user()->role) }}<small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small></p>
                            </li>
                            <li class="user-footer">
                                <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Profile</a>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <a href="{{ route('logout') }}" class="btn btn-default btn-flat float-right" onclick="event.preventDefault(); this.closest('form').submit();">Sign out</a>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="{{ route('redirect') }}" class="brand-link">
                    <img src="{{ asset('adminlte/dist/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo" class="brand-image opacity-75 shadow">
                    <span class="brand-text fw-light">{{ ucfirst(Auth::user()->role) }} E-Voting</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                        @php
                            $dashboardRoute = 'dashboard';
                            if (Auth::user()->role == 'admin') $dashboardRoute = 'admin.dashboard';
                            if (Auth::user()->role == 'panitia') $dashboardRoute = 'panitia.dashboard';
                        @endphp
                        <li class="nav-item"><a href="{{ route($dashboardRoute) }}" class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}"><i class="nav-icon bi bi-speedometer"></i><p>Dasbor</p></a></li>
                        @if(in_array(Auth::user()->role, ['admin', 'panitia']))
                        <li class="nav-item"><a href="{{ route('admin.pemilih.index') }}" class="nav-link {{ request()->routeIs('admin.pemilih.index') ? 'active' : '' }}"><i class="nav-icon bi bi-people-fill"></i><p>Manajemen Pemilih</p></a></li>
                        @endif
                        @if(Auth::user()->role == 'admin')
                        <li class="nav-item"><a href="{{ route('kandidat.index') }}" class="nav-link {{ request()->routeIs('kandidat.*') ? 'active' : '' }}"><i class="nav-icon bi bi-person-badge-fill"></i><p>Manajemen Kandidat</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.panitia.index') }}" class="nav-link {{ request()->routeIs('admin.panitia.index') ? 'active' : '' }}"><i class="nav-icon bi bi-person-lines-fill"></i><p>Manajemen Panitia</p></a></li>
                        @endif
                        <li class="nav-item"><a href="{{ route('admin.hasil.index') }}" class="nav-link {{ request()->routeIs('admin.hasil.index') ? 'active' : '' }}"><i class="nav-icon bi bi-bar-chart-fill"></i><p>Hasil Suara</p></a></li>
                        <li class="nav-item"><a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ request()->routeIs('admin.pengaturan.index') ? 'active' : '' }}"><i class="nav-icon fas fa-cogs"></i><p>Pengaturan</p></a></li>
                    </ul>
                </nav>
            </div>
        </aside>

                    <main class="app-main">
                        <div class="app-content">
                        <div class="container-fluid pt-3">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    @yield('content')
                </div>
        </main>

        <footer class="app-footer">
            <div class="float-end d-none d-sm-inline">Proyek E-Voting</div>
            <strong>Copyright &copy; 2025-2026 <a href="#">E-Votte</a>.</strong> All rights reserved.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.10.1/browser/overlayscrollbars.browser.es6.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 2000,
            showConfirmButton: false
        });
    @endif
    @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
        });
    @endif
</script>
@stack('scripts')
</body>
</html>