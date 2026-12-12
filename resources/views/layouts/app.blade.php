<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Panjat Tebing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark d-lg-none">
        <div class="container-fluid">
            <span class="navbar-brand">Admin Panjat Tebing</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <div class="d-lg-flex">
        <aside class="offcanvas-lg offcanvas-start text-bg-dark flex-shrink-0" id="sidebar" style="width: 240px">
            <div class="d-flex flex-column p-3 w-100 min-vh-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">Panjat Tebing</h5>
                    <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebar"></button>
                </div>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link 
                        text-white {{ request()->routeIs('dashboard') ? 
                        'active' : '' }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pemain.index') }}" class="nav-link 
                        text-white {{ request()->routeIs('pemain.*') ? 
                        'active' : '' }}">Data Pemain</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('jadwal.index') }}" class="nav-link 
                        text-white {{ request()->routeIs('jadwal.*') ? 
                        'active' : '' }}">Jadwal Pertandingan</a>
                    </li>
                </ul>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light w-100">Logout ({{ auth()->user()->username }})</button>
                </form>
            </div>
        </aside>

        <main class="flex-grow-1 p-4" style="min-width: 0">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>