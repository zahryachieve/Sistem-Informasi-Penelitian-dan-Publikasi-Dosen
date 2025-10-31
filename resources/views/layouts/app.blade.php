<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Penelitian')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background: #0d6efd;
            color: #fff;
            position: fixed;
            width: 250px;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .navbar {
            background: #fff;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center mb-4"><i class="bi bi-mortarboard"></i> SIP Dosen</h4>
        @if(Auth::user()->role === 'Admin')
            <a href="{{ route('dashboard.admin') }}" class="{{ request()->routeIs('dashboard.admin') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('research.index') }}"><i class="bi bi-journal-text"></i> Data Penelitian</a>
            <a href="#"><i class="bi bi-people"></i> Data Pengguna</a>
        @elseif(Auth::user()->role === 'Dosen')
            <a href="{{ route('dashboard.dosen') }}" class="{{ request()->routeIs('dashboard.dosen') ? 'active' : '' }}"><i class="bi bi-house-door"></i> Dashboard</a>
            <a href="{{ route('research.index') }}"><i class="bi bi-journal-text"></i> Penelitian Saya</a>
        @elseif(Auth::user()->role === 'Reviewer')
            <a href="{{ route('dashboard.reviewer') }}" class="{{ request()->routeIs('dashboard.reviewer') ? 'active' : '' }}"><i class="bi bi-clipboard-check"></i> Dashboard</a>
            <a href="{{ route('research.index') }}"><i class="bi bi-file-earmark-text"></i> Review Penelitian</a>
        @endif

        <hr>
        <a href="#" onclick="document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
    </div>

    <!-- Navbar -->
    <nav class="navbar shadow-sm px-4">
        <div class="container-fluid">
            <span class="fw-bold">{{ Auth::user()->name }} ({{ Auth::user()->role }})</span>
            <div>
                <i class="bi bi-bell me-3"></i>
                <i class="bi bi-person-circle"></i>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="content">
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
